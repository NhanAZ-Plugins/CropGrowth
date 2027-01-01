# BDS bone meal observations

## Test environment

The reference server was the official Windows BDS 1.26.71.1, using protocol 2259. The comparison server was Axolotl-PM 5.53.1, reporting Bedrock 1.26.70 with protocol 2259, running PHP 8.4.28. The BDS world was disposable, with GameTest and beta script APIs enabled and random ticks disabled. The simulated player used Survival mode.

The [GameTest pack](../tests/bds-gametest/behavior_pack) builds a small fixture and uses a simulated player's normal interaction. The script does not implement fertilizer behavior. The separate Bedrock Engineering Suite Golem observed the BDS connection. Decoded server-to-client LevelEvent packets were matched to the test's target position and time window. The [observations](../tests/bds-gametest/observations.json) contain the target block states, remaining item count, nearby item-entity delta and matching event result.

The 102 rows represent individual fixtures and state variants, each sampled once. Four follow-up fixtures target the upper halves of tall flowers. A matching event 2005 indicates that the observer received the bone meal event at the target. It does not establish visual rendering or audible playback. A target state marked unchanged can still have produced growth elsewhere or dropped an item. The item-entity delta is a local count within five blocks and may include unrelated entities. GameTest inventory behavior can differ from a graphical client. The [repeated samples](../tests/bds-gametest/repeated-observations.json) provide additional observations for selected cases.

## Results that affect the plugin

| Case | BDS observation | Axolotl-PM 5.53.1 and plugin |
|---|---|---|
| Single flowers | The initial stone-surrounded fixtures did not consume bone meal or send 2005. Follow-up grass patches produced 2005 and spread flowers. | All 12 flowers produced 2005 with nearby grass. The plugin approximates suitable space without growing flowers. See the [small-flower audit](SMALL-FLOWERS.md). |
| Double flowers | Lilac, peony, rose bush and sunflower consumed one item and sent 2005 on either half. The lower-half samples produced an item entity. | The plugin now sends 2005 on the clicked half. All eight Survival tests retained 64 bone meal because native fertilizer handling is absent. Flower drops and consumption await Axolotl-PM support. |
| Sea pickle | A pickle on live coral consumed one item, changed its cluster state and sent 2005. | Direct use produced no event or consumption. The native handler is absent. |
| Moss and pale moss | Both tested blocks consumed one item and sent 2005. | No matching fertilizer handler exists in the pinned source. The plugin leaves them disabled. |
| Short grass and fern | Both changed into double plants and sent 2005. The GameTest inventory remained at 64 in these samples. | Both produced 2005 and consumed one item in the Survival fixture. |
| Rooted dirt | With air below, the sample consumed one item and sent 2005. | The fixture received 2005 and retained 64 items. The pinned native handler places roots but returns false after the placement. This needs an upstream fix and a retest. |
| Underwater substrates | Single-water-layer samples varied. Two-layer follow-up samples also produced events on normal and coarse dirt. | The plugin emits an approximation for supported substrates. Its shallow-water check can emit where BDS did not. Native aquatic growth and consumption remain absent. See the [vanilla audit](VANILLA-BONE-MEAL.md). |
| Nylium | Crimson produced 2005 in 7 of 12 repeated trials and warped in 12 of 12. | The native handler consumes on an open top. The plugin follows that use, including attempts that yield no vegetation. |
| Dark oak | A single sapling produced no event or consumption in 12 trials. | The pinned tree factory lacks dark oak support. The plugin does not emit an effect. A 2×2 group remains untested. |

The BDS samples also include immature and mature crops, blocked growth, both nylium types, netherrack with and without nearby nylium, and directly tested plants. The [small-flower follow-up](SMALL-FLOWERS.md) adds 24 fixture variants and repeated trials. The [Axolotl-PM observations](../tests/bds-gametest/axolotl-observations.json) record 60 Survival interactions. The [tall-flower follow-up](../tests/bds-gametest/tall-flower-observations.json) records eight half-specific tests and a dandelion control. The local Suite extension sent a block transaction to the test server. The packet result was matched at the target and the remaining count was read from the server fixture. Block state IDs are specific to the pinned server build.

The BDS fixtures were in the Overworld. The biome and seed were not recorded. The samples do not establish behavior across biomes, every plant state or every blocked arrangement. Both halves were tested for the four tall flowers. Direct seagrass and kelp interactions still need a valid underwater fixture. The repeated counts describe these trials and do not establish a general probability.

## Reproducing the tests

Use a disposable BDS world with cheats, GameTest and beta APIs enabled. Install the behavior pack from [behavior_pack](../tests/bds-gametest/behavior_pack) and activate it for that world. The pack depends on `@minecraft/server` 2.0.0 and `@minecraft/server-gametest` 1.0.0-beta. Never enable it on a production world.

Run a case from the BDS console with the following commands.

~~~text
gametest clearall
gametest run bme:wheat
~~~

The console prints `BME_RESULT` with the target, ray hit, before and after states, item count and nearby item delta. A missed target fails the test with `BME_ERROR`. A successful GameTest means the interaction was recorded, including cases where bone meal had no effect. The script deliberately does not assert a particular random outcome. Run other names from `main.js` in the same way.

Connect a separate Suite Golem near the test structure and capture decoded packets. The test structure's coordinates appear in `BME_RESULT`. Keep the observer within view distance. Match `LevelEvent` with `EventType=2005` and the target position. Capture block updates separately when investigating changes outside the target. The capture may contain account and network information and should remain private.

The tested Suite revision was `188e442b33a573d79a24f33b0dcbc019900e25cd` (v0.12.0). The [local patch](../tests/bds-gametest/bedrock-suite-v0.12.0.patch) adds block interaction for the Axolotl-PM fixture, retains teleport coordinates for Survival interactions, and permits local NetherNet access to BDS at `127.0.0.1:19142`. Apply it to a separate clean Suite checkout using `git apply`, then build using the Suite's Go instructions. The HTTP transport exception is limited to that loopback address. BDS authentication used a cached authorized account.

~~~text
golem network --server 127.0.0.1:19142 --auth device --cached-auth-only --capture <private-directory> --follow-transfers=false
~~~

For the Axolotl-PM run, install the [disposable fixture](BEHAVIOR-AUDIT.md#axolotl-pm-fixture) and the plugin. Use the patched Golem on the local PM port with `--auth none`. Set the test player to Survival, prepare a case with `bmeaudit WHEAT normal`, then send the following JSON line to the Golem's stdin and inspect `bmeaudit state` on the server.

~~~json
{"op":"use_block","slot":0,"x":264,"y":100,"z":264}
~~~

The local patch and fixture are for controlled testing only. Remove them from production deployments. The protocol observer does not render particles or play audio. Confirm the audiovisual result using a graphical Bedrock client when that distinction matters.

## Individual BDS samples

The complete target states and item-entity deltas are in the observation JSON. The table below compares the target state only.

| Case | Target state changed | Items consumed | Event 2005 at target |
|---|---|---:|---|
| `wheat` | yes | 1 | yes |
| `carrots` | yes | 1 | yes |
| `potatoes` | yes | 1 | yes |
| `beetroot` | yes | 1 | yes |
| `melonstem` | yes | 1 | yes |
| `pumpkinstem` | yes | 1 | yes |
| `cocoa` | yes | 1 | yes |
| `berries` | yes | 1 | yes |
| `bamboo` | no | 1 | yes |
| `bamboosapling` | yes | 1 | yes |
| `cavevines` | yes | 1 | yes |
| `twistingvines` | no | 1 | yes |
| `pitchercrop` | yes | 1 | yes |
| `oak` | no | 1 | yes |
| `birch` | yes | 1 | yes |
| `acacia` | no | 1 | yes |
| `spruce` | no | 1 | yes |
| `jungle` | no | 1 | yes |
| `darkoak` | no | 0 | no |
| `azalea` | yes | 1 | yes |
| `floweringazalea` | yes | 1 | yes |
| `redmushroom` | no | 0 | no |
| `brownmushroom` | no | 0 | no |
| `crimsonfungus` | yes | 1 | yes |
| `warpedfungus` | no | 1 | yes |
| `allium` | no | 0 | no |
| `azurebluet` | no | 0 | no |
| `blueorchid` | no | 0 | no |
| `cornflower` | no | 0 | no |
| `dandelion` | no | 0 | no |
| `lilyofthevalley` | no | 0 | no |
| `orangetulip` | no | 0 | no |
| `oxeyedaisy` | no | 0 | no |
| `pinktulip` | no | 0 | no |
| `poppy` | no | 0 | no |
| `redtulip` | no | 0 | no |
| `whitetulip` | no | 0 | no |
| `lilac` | no | 1 | yes |
| `peony` | no | 1 | yes |
| `rosebush` | no | 1 | yes |
| `sunflower` | no | 1 | yes |
| `pinkpetals` | yes | 1 | yes |
| `shortgrass` | yes | 0 | yes |
| `fern` | yes | 0 | yes |
| `bigdripleaf` | yes | 1 | yes |
| `glowlichen` | no | 1 | yes |
| `grassblock` | no | 1 | yes |
| `dirt` | no | 0 | no |
| `crimsonnylium` | no | 0 | no |
| `warpednylium` | no | 1 | yes |
| `netherrack` | yes | 1 | yes |
| `claywater` | no | 1 | yes |
| `sandwater` | no | 0 | no |
| `redsandwater` | no | 1 | yes |
| `gravelwater` | no | 0 | no |
| `dirtwater` | no | 1 | yes |
| `moss` | no | 1 | yes |
| `netherwart` | no | 0 | no |
| `rooteddirt` | no | 1 | yes |
| `torchflower` | yes | 1 | yes |
| `seapickle` | yes | 1 | yes |
| `coarsedirt` | no | 0 | no |
| `wheatmature` | no | 0 | no |
| `carrotsmature` | no | 0 | no |
| `potatoesmature` | no | 0 | no |
| `melonmature` | no | 0 | no |
| `pumpkinmature` | no | 0 | no |
| `berriesmature` | yes | 0 | no |
| `palemoss` | no | 1 | yes |
| `eyeblossom` | no | 0 | no |
| `hangingroots` | no | 0 | no |
| `crimsonroots` | no | 0 | no |
| `warpedroots` | no | 0 | no |
| `netherwartblock` | no | 0 | no |
| `warpedwartblock` | no | 0 | no |
| `chorusflower` | no | 0 | no |
| `sugarcane` | no | 1 | yes |
| `cactus` | no | 0 | no |
| `smalldripleaf` | yes | 1 | yes |
| `petalsmax` | no | 1 | yes |
| `beetrootmax` | no | 0 | no |
| `netherrackdry` | no | 0 | no |
| `bambooblocked` | no | 0 | no |
| `grassblocked` | no | 0 | no |
| `crimsonblocked` | no | 0 | no |
| `weepingvines` | no | 1 | yes |
| `coarsewater` | no | 0 | no |
| `mudwater` | no | 0 | no |
| `podzolwater` | no | 0 | no |
| `myceliumwater` | no | 0 | no |
| `muddry` | no | 0 | no |
| `podzoldry` | no | 0 | no |
| `myceliumdry` | no | 0 | no |
| `sanddry` | no | 0 | no |
| `redsanddry` | no | 0 | no |
| `graveldry` | no | 0 | no |
| `claydry` | no | 0 | no |
| `warpedblocked` | no | 0 | no |
| `lilacupper` | no | 1 | yes |
| `peonyupper` | no | 1 | yes |
| `rosebushupper` | no | 1 | yes |
| `sunflowerupper` | no | 1 | yes |
