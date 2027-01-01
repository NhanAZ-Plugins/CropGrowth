# BoneMealEffects

Play bone meal growth effects for supported plants on Axolotl-PM

[![CI](https://github.com/NhanAZ-Plugins/BoneMealEffects/actions/workflows/build.yml/badge.svg)](https://github.com/NhanAZ-Plugins/BoneMealEffects/actions/workflows/build.yml)
[![Latest release](https://img.shields.io/github/v/release/NhanAZ-Plugins/BoneMealEffects)](https://github.com/NhanAZ-Plugins/BoneMealEffects/releases/latest)
[![License](https://img.shields.io/github/license/NhanAZ-Plugins/BoneMealEffects)](https://github.com/NhanAZ-Plugins/BoneMealEffects/blob/main/LICENSE)
[![Discord](https://img.shields.io/discord/986553214889517088?label=Discord&logo=discord&logoColor=white&color=5865F2)](https://discord.gg/j2X83ujT6c)


## Behavior

The plugin adds the Bedrock bone meal sound and green particle event for supported Axolotl-PM interactions. Axolotl-PM remains responsible for growth, drops and item use. Supported saplings emit on a bone meal attempt, including blocked growth. Some interactions use state checks before the server handles the block, so a later cancellation can still leave an effect.

Underwater substrate effects are an approximation for shallow water. They do not add waterlogging or aquatic growth to Axolotl-PM. Lilac, peony, rose bush and sunflower emit the BDS effect on either half. Small flowers emit an effect when nearby grass has room for a flower. These flower effects do not add native spread, drops or bone meal consumption. Direct sea pickle interactions do not emit effects.

The [vanilla audit](docs/VANILLA-BONE-MEAL.md) compares the Minecraft Wiki, BDS observations and the plugin algorithm. The [behavior audit](docs/BEHAVIOR-AUDIT.md) lists native block behavior, limitations and the roadmap. The [BDS audit](docs/BDS-AUDIT.md) records GameTest results and Suite packet observations. The [small-flower audit](docs/SMALL-FLOWERS.md) covers vanilla spread and particle packets.

There are no commands, permissions or configuration options.

![BoneMealEffects example](https://user-images.githubusercontent.com/60387689/178136951-db5c3b65-80c2-462b-b3cf-50b90992d7b5.png)

## Requirements and compatibility

- Axolotl-PM 5.53.1 is the current analysis and build target.
- PHP 8.4 in the Axolotl-PM 5 toolchain.

The plugin declares API `5.9.0` as its minimum. The current PHPStan and build checks use the pinned Axolotl-PM 5.53.1 source. Compatibility with other server versions requires separate testing.

## Installation

Download `BoneMealEffects.phar` from a verified [GitHub release](https://github.com/NhanAZ-Plugins/BoneMealEffects/releases), place it in the server's `plugins/` directory and restart the server.

If upgrading from CropGrowth, remove `CropGrowth.phar` before installing `BoneMealEffects.phar` to avoid loading both plugins.

## Building and testing

Install the locked development dependencies and run PHPStan locally.

```sh
composer install --no-interaction --prefer-dist --no-scripts --no-plugins
composer analyse
```

The optional [test fixture](docs/BEHAVIOR-AUDIT.md#axolotl-pm-fixture) is for disposable worlds only. It is excluded from the production plugin.

The analysis uses level `max`, checks `src/`, and targets PHP 8.4. The locked Axolotl-PM dependency supplies the server API types. PHPStan stores its local cache in `.phpstan-cache/`.

The [build workflow](.github/workflows/build.yml) installs locked Composer development dependencies, runs PHPStan level max, builds the PHAR with [DevTools](https://github.com/AxolotlBucketLabs/DevTools), and verifies its contents and digest. The workflow pins the Axolotl-PM source and uses DevTools `@latest`. Particle and sound behavior with a Bedrock client requires an in-game check.

## License and support

The plugin source is licensed under [GPL-3.0](LICENSE). For help, use [NhanAZ Discord](https://discord.gg/j2X83ujT6c).
