# Small flowers and bone meal

## Vanilla behavior

In Bedrock Edition, using bone meal on a small flower can spread flowers onto nearby grass blocks within a 7×7 square. Most flowers spread their own type. Dandelions and poppies can also produce each other. The [Minecraft Wiki flower section](https://minecraft.wiki/w/Small_Flower#Post-generation) describes the behavior and exceptions for wither roses, torchflowers and golden dandelions. The [bone meal page](https://minecraft.wiki/w/Bone_meal) describes grass-block growth and double flowers separately.

The following table records direct use on each flower. The BDS column refers to the first open grass-patch trial. The Axolotl-PM column refers to a Survival interaction with the plugin enabled and nearby grass. The source and packet observations are in [small-flower-observations.json](../tests/bds-gametest/small-flower-observations.json).

| Flower | Vanilla Bedrock behavior | BDS event | Axolotl-PM with plugin |
|---|---|---|---|
| [Allium](https://minecraft.wiki/w/Allium) | Spreads alliums onto grass. | 2005, data 0 | 2005, data 0 |
| [Azure bluet](https://minecraft.wiki/w/Azure_Bluet) | Spreads azure bluets onto grass. | 2005, data 0 | 2005, data 0 |
| [Blue orchid](https://minecraft.wiki/w/Blue_Orchid) | Spreads blue orchids onto grass. | 2005, data 0 | 2005, data 0 |
| [Cornflower](https://minecraft.wiki/w/Cornflower) | Spreads cornflowers onto grass. | 2005, data 0 | 2005, data 0 |
| [Dandelion](https://minecraft.wiki/w/Dandelion) | Spreads dandelions and can produce poppies. | 2005, data 0 | 2005, data 0 |
| [Lily of the valley](https://minecraft.wiki/w/Lily_of_the_Valley) | Spreads lilies of the valley onto grass. | 2005, data 0 | 2005, data 0 |
| [Orange tulip](https://minecraft.wiki/w/Tulip) | Spreads orange tulips onto grass. | 2005, data 0 | 2005, data 0 |
| [Oxeye daisy](https://minecraft.wiki/w/Oxeye_Daisy) | Spreads oxeye daisies onto grass. | 2005, data 0 | 2005, data 0 |
| [Pink tulip](https://minecraft.wiki/w/Tulip) | Spreads pink tulips onto grass. | 2005, data 0 | 2005, data 0 |
| [Poppy](https://minecraft.wiki/w/Poppy) | Spreads poppies and can produce dandelions. | 2005, data 0 | 2005, data 0 |
| [Red tulip](https://minecraft.wiki/w/Tulip) | Spreads red tulips onto grass. | 2005, data 0 | 2005, data 0 |
| [White tulip](https://minecraft.wiki/w/Tulip) | Spreads white tulips onto grass. | 2005, data 0 | 2005, data 0 |

## Test method and limits

The initial BDS fixtures placed stone around the flower and grass only below it. All 12 failed to consume bone meal or send event 2005. The follow-up placed a grass patch around the target and matched the Golem's decoded `LevelEvent` packets to the clicked position. All 12 produced event 2005 in the first patch run. A second run recorded nearby flower counts and included one white-tulip attempt with no spread, no consumption and no event. Eight further white-tulip trials spread flowers and sent the event.

Three trials each with 3×3 and 5×5 grass patches produced the event. Single adjacent or diagonal grass and covered grass each failed in one trial. These sparse samples do not establish a minimum number of grass blocks or a probability. A flower on dirt with surrounding grass also produced the event. The biome and seed were not recorded.

The pinned Axolotl-PM `Flower` class has no native fertilizer spread handler. The plugin checks a bounded 7×5×7 area for a grass block with air above it and sends the effect at the clicked flower. It does not place flowers, consume bone meal or simulate random spreading. The check can emit an effect when BDS would fail a random spread attempt. It can also miss placements involving non-air replaceable blocks. Revisit the check when Axolotl-PM gains native flower spreading and retest the event against actual growth.

Use the [BDS procedure](BDS-AUDIT.md#reproducing-the-tests) to run `bme:patchallium`, `bme:flowercenter` and the other `patch` and `flower` cases. The disposable Axolotl-PM fixture accepts `bmeaudit ALLIUM flowerpatch` and `bmeaudit ALLIUM normal`. Capture the target event with the patched Golem. The tests used BDS 1.26.71.1 and Axolotl-PM 5.53.1 with protocol 2259. No graphical client was used to verify rendering or sound.

## Single-block and area particles

The old `standardParticle(0, 0, position)` call encoded `ADD_PARTICLE_MASK | 0`, which is event `0x4000`. Its first zero was a particle ID and its second zero was event data. The current implementation sends `BONE_MEAL_USE`, event 2005, with data 0. The [locked protocol implementation](https://github.com/axolotl-pm/BedrockProtocol/blob/b524414e244d6e1cf6c5ab3006614fcf8d6d9a28/src/LevelEventPacket.php) defines these as different event paths. The [Mojang packet schema](https://mojang.github.io/bedrock-protocol-docs/1.26.70-preview.26/packets/level-event-packet/) describes the event ID, position and data fields.

The BDS captures for small flowers, tall flowers and the grass-block control all used event 2005 with data 0 at the clicked position. Flower spread also changed nearby blocks. The capture contains no area radius in event data and does not show how the graphical client renders the effect. The client may use the local block or world state, but the packet alone cannot establish its rendering rules. Since the plugin does not spread blocks, an identical event does not guarantee the same visible area as BDS. Compare a graphical Bedrock client against both servers before claiming visual parity.
