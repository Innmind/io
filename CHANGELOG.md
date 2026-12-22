# Changelog

## 4.3.0 - 2026-12-22

### Changed

- Requires `innmind/validation:~3.3`
- Requires `innmind/static-analysis:~2.1`

## 4.2.0 - 2026-08-23

### Added

- Internal `Innmind\IO\IO::asAsync()`

### Deprecated

- `Innmind\IO\IO::async()`

## 4.1.3 - 2026-08-16

### Changed

- Verify if paths are links before there are directories (as a link can represent a directory)

### Fixed

- Deleting a link pointing to a directory now delete the link instead of the directory content
- Flagging a stream as blocking was set as non-blocking
- Timeout periods above the minute were not taking into account
- Socket client options are applied when connecting, not after
- Broken links couldn't be removed
- Transport options were not applied when starting a internet server

## 4.1.2 - 2026-08-01

### Changed

- Requires PHP `8.5`
- Requires `innmind/url:~5.4`
- Requires `innmind/black-box:~7.0`

### Fixed

- All paths are declared as file paths to allow otherwise restricted `?` and `#`

## 4.1.1 - 2026-04-09

### Fixed

- Taking over a socket didn't remove the correct path (missed the `.sock` extension)

## 4.1.0 - 2026-04-05

### Added

- `Innmind\IO\Frame::keep()`

### Fixed

- Taking over a socket address in a simulated environment (as it tried to delete a concrete file)

## 4.0.0 - 2026-01-25

### Added

- `Innmind\IO\Files::require()`
- `Innmind\IO\Files::access()`
- `Innmind\IO\Files::create()`
- `Innmind\IO\Files::exists()`

### Changed

- Requires PHP `8.4`
- Requires `innmind/immutable:~6.0`
- Requires `innmind/time:~1.0`

## 3.5.1 - 2025-08-18

### Fixed

- Internal async implementation

## 3.5.0 - 2025-08-17

### Added

- Async improvements

## 3.4.1 - 2025-08-17

### Fixed

- Internal async design

## 3.4.0 - 2025-08-17

### Added

- `Innmind\IO\IO::async()` (This is an internal feature for `innmind/async` that may introduce BC breaks in next minor versions)

## 3.3.1 - 2025-08-08

### Fixed

- Trying to switch between blocking/non-blocking on a closed stream was throwing an exception

## 3.3.0 - 2025-08-08

### Added

- `Innmind\IO\Streams\Stream\Write::sinkAttempts()`
- `Innmind\IO\Sockets\Clients\Client::sinkAttempts()`

## 3.2.0 - 2025-05-09

### Added

- `Innmind\IO\Files\Temporary::close()`
- `Innmind\IO\Files\Temporary::push()`

## 3.1.0 - 2025-04-21

### Added

- `Innmind\IO\Streams\Stream\Read\Pool::nonBlocking()`

### Fixed

- `Innmind\IO\Streams\Stream\Read\Pool` was losing the id type when calling `->watch()`, `->timeoutAfter()` or `->toEncoding()`

## 3.0.1 - 2025-04-13

### Fixed

- Losing frame type when calling `$io->streams()->acquire()->read()->frames()->rewindable()`

## 3.0.0 - 2025-04-13

### Added

- `Innmind\IO\Frame::buffer()`
- Ability to write to a file
- Ability to create a temporary file
- Ability to create a socket pair

### Changed

- `Innmind\IO\IO::of()` has been renamed `IO::fromAmbientAuthority()`
- `Innmind\IO\Readable\Frame` has been moved to `Innmind\IO\Frame` and is now a `final class`
- The overhaul API has changed to merge `innmind/stream` and `innmind/socket` in this package. Refer to the documentation to see how to use it.

### Removed

- `->until()` method on a `Frame` sequence has been removed, you should call `->takeWhile()` on the produced `Innmind\Immutable\Sequence` instead

## 2.7.0 - 2024-03-09

### Added

- `Innmind\IO\Sockets::servers()`
- `Innmind\IO\Sockets\Servers`
- `Innmind\IO\Sockets\Server\Pool`

### Changed

- Requires `innmind/immutable:~5.2`

## 2.6.0 - 2024-03-09

### Added

- `Innmind\IO\Sockets\Client::abortWhen()`

## 2.5.0 - 2023-12-10

### Added

- `Innmind\IO\IO::sockets()`

## 2.4.1 - 2023-12-03

### Fixed

- `Innmind\IO\Readable\Frame\NoOp` constructor type
- Frames types transitions via `::filter()`, `::map()` and `::flatMap()`

## 2.4.0 - 2023-12-03

### Added

- `Innmind\IO\Readable\Frame\NoOp`

### Changed

- `Innmind\IO\Readable\Frame` transformations methods are declared mutation free
- `Innmind\IO\Readable\Frame\Chunk` makes sure the read chunk is of the expected size

## 2.3.1 - 2023-11-25

### Fixed

- Fix reading frames when reading triggers the stream end

## 2.3.0 - 2023-11-25

### Added

- `Innmind\IO\Readable\Stream::unwrap()`
- `Innmind\IO\Readable\Stream::frames()`
- `Innmind\IO\Readable\Frame`
- `Innmind\IO\Readable\Frames`
- `Innmind\IO\Readable\Frame\Chunk`
- `Innmind\IO\Readable\Frame\Chunks`
- `Innmind\IO\Readable\Frame\Composite`
- `Innmind\IO\Readable\Frame\FlatMap`
- `Innmind\IO\Readable\Frame\Line`
- `Innmind\IO\Readable\Frame\Map`
- `Innmind\IO\Readable\Frame\Sequence`

## 2.2.0 - 2023-10-15

### Added

- `Innmind\IO\Readable\Stream::size()`

## 2.1.0 - 2023-10-15

### Added

- `Innmind\IO\Readable\Chunks::lazy()`
- `Innmind\IO\Readable\Chunks\Lazy`
- `Innmind\IO\Readable\Stream::lines()`
- `Innmind\IO\Readable\Lines`

## 2.0.0 - 2023-09-17

### Added

- Support for `innmind/immutable:~5.0`

### Changed

- All encodings are represented with `Innmind\Immutable\Str\Encoding`

### Removed

- Support for PHP `8.1`
