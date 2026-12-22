<?php
declare(strict_types = 1);

namespace Innmind\IO\Internal\Async;

use Innmind\IO\Internal\{
    Watch,
    Watch\Ready,
    Stream,
    Socket\Server,
};
use Innmind\Time\{
    Clock,
    Point,
    Period,
};
use Innmind\Immutable\{
    Sequence,
    Maybe,
    Attempt,
};

/**
 * @internal
 */
final class Suspended
{
    /**
     * @psalm-mutation-free
     *
     * @param Maybe<Period> $timeout
     * @param Sequence<Stream|Server> $read
     * @param Sequence<Stream> $write
     * @param Maybe<Period> $remaining
     */
    private function __construct(
        private Point $at,
        private Maybe $timeout,
        private Sequence $read,
        private Sequence $write,
        private Maybe $remaining,
    ) {
    }

    /**
     * @psalm-pure
     *
     * @param Maybe<Period> $timeout
     * @param Sequence<Stream|Server> $read
     * @param Sequence<Stream> $write
     */
    public static function of(
        Point $at,
        Maybe $timeout,
        Sequence $read,
        Sequence $write,
    ): self {
        return new self(
            $at,
            $timeout,
            $read,
            $write,
            $timeout,
        );
    }

    /**
     * @psalm-mutation-free
     *
     * @param ?Period $timeout This is for another Fiber that needs to halt maybe for a shorter time than this suspension
     */
    public function watch(?Period $timeout = null): Watch
    {
        $timeout = Maybe::of($timeout);
        $watch = Watch::sync();
        $watch = Maybe::all($this->remaining, $timeout)
            ->map(static fn(Period $a, Period $b) => match (true) {
                $a
                    ->asElapsedPeriod()
                    ->longerThan(
                        $b->asElapsedPeriod(),
                    ) => $b,
                default => $a,
            })
            ->otherwise(fn() => $this->remaining)
            ->otherwise(static fn() => $timeout)
            ->match(
                $watch->timeoutAfter(...),
                static fn() => $watch,
            );
        $watch = $this->read->reduce(
            $watch,
            static fn(Watch $watch, $stream) => $watch->forRead($stream),
        );
        $watch = $this->write->reduce(
            $watch,
            static fn(Watch $watch, $stream) => $watch->forWrite($stream),
        );

        return $watch;
    }

    /**
     * @param Attempt<Ready> $ready
     */
    public function next(
        Clock $clock,
        Attempt $ready,
    ): self|Resumable {
        $error = $ready->match(
            static fn() => false,
            static fn() => true,
        );

        if ($error) {
            // The drawback of resuming with the error is that an error occuring
            // due to another Fiber will affect all of them as for now there is
            // no way to distinguish due which Fiber the watch failed.
            // This will need real world experience to know if this approach is
            // ok or not.
            return Resumable::of($ready);
        }

        $ready = $ready->unwrap();

        $read = $this->read->intersect($ready->toRead());
        $write = $this->write->intersect($ready->toWrite());

        if (!$read->empty() || !$write->empty()) {
            return Resumable::of(Attempt::result(new Ready($read, $write)));
        }

        $now = $clock->now();
        $expectedEnd = $this->timeout->map(
            $this->at->goForward(...),
        );
        $overshoot = $expectedEnd
            ->map($now->aheadof(...))
            ->match(
                static fn($overshoot) => $overshoot,
                static fn() => false, // can't overshoot when waiting forever
            );

        if ($overshoot) {
            return Resumable::of(Attempt::result(new Ready(
                Sequence::of(),
                Sequence::of(),
            )));
        }

        return new self(
            $this->at,
            $this->timeout,
            $this->read,
            $this->write,
            $expectedEnd->map(
                static fn($point) => $point
                    ->elapsedSince($now)
                    ->asPeriod(),
            ),
        );
    }
}
