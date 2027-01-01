# Vanilla bone meal audit

## Scope and evidence

This audit covers the fertilizer table and plant-creation sections of the [Minecraft Wiki bone meal page](https://minecraft.wiki/w/Bone_meal), consulted on 2027-01-01. The wiki combines editions. Its Bedrock-only entries and conditions are identified below. Generic descriptions are reference material, and their probabilities are not assumed to be Bedrock measurements.

The reference run used BDS 1.26.71.1 and Bedrock Engineering Suite with protocol 2259. The comparison used Axolotl-PM 5.53.1, PHP 8.4.28 and the source pinned in [composer.lock](../composer.lock). See the [baseline BDS observations](../tests/bds-gametest/observations.json), [additional BDS trials](../tests/bds-gametest/vanilla-followup.json), [PM observations](../tests/bds-gametest/axolotl-observations.json) and [BDS test procedure](BDS-AUDIT.md#reproducing-the-tests). The [small-flower audit](SMALL-FLOWERS.md) and [tall-flower observations](../tests/bds-gametest/tall-flower-observations.json) cover the flower follow-ups.

The additional BDS runs contain 46 fixtures. Each row records the remaining stack and whether a decoded 2005 packet matched the target. The [patched PM oak check](../tests/bds-gametest/sapling-followup.json) used one blocked and one open interaction. Both produced one 2005 packet with data 0. The open interaction also logged a structure event. The blocked interaction retained 64 bone meal on PM. The open inventory count was not recorded.

BDS tests used a simulated Survival player in a disposable world. The Suite observed server-to-client packets. Event 2005 at the target is evidence of an emitted event, not of the visible particle shape or sound playback. The biome and seed were not recorded. Some fixtures bypass normal placement and do not cover every state, light level, dimension or obstruction.

The plugin sends only the bone meal event. Axolotl-PM owns growth, drops and item use. A missing native handler is left disabled except for the documented small-flower, tall-flower and underwater approximations. An effect can precede a later cancellation or a failed native growth attempt.

## Crops and trees

| Plant | Vanilla behavior described by the wiki | Algorithm and evidence |
|---|---|---|
| Wheat, carrots, potatoes | Advance several growth stages until mature. | `General` checks age below maximum. BDS and PM sent 2005 for immature crops. Mature BDS samples did not. |
| Beetroots | The wiki describes a chance to advance one stage. | `General` checks age. In 12 additional BDS trials, all consumed one item and sent 2005. Observed growth from 0 reached 2–4 in the recorded samples. The pinned PM crop handler adds 2–5, capped at its maximum. Do not use the wiki percentage as a Bedrock rule. |
| Melon and pumpkin stems | Advance the stem, without directly producing a fruit. | `General` checks stem age. Immature BDS and PM samples sent 2005. Mature BDS samples did not. Melon and pumpkin blocks have no direct effect. |
| Cocoa, sweet berry bush | Advance one stage until mature. | `General` checks age. Both immature BDS and PM samples sent 2005. Mature berry BDS sample did not. |
| Bamboo, bamboo shoot | Bamboo extends upward. A shoot becomes bamboo. The wiki notes blocked bamboo may waste bone meal. | `Bamboo` checks the tip, space and PM height limit. BDS and PM open samples sent 2005. The blocked BDS sample did not. Other obstructions and build limits remain unverified. |
| Sugar cane | Bedrock grows cane up to three blocks. Java has no direct effect. | `General` checks the column from its base. BDS two-high cane sent 2005 and consumed one. Three-high cane did neither. PM handles growth. |
| Oak, birch, acacia, spruce and jungle saplings | Saplings can attempt tree growth and can waste bone meal when blocked. | `Sapling` emits on interaction for these five PM-supported types. BDS blocked oak sent 2005 and consumed one. PM blocked oak retained the item, while the patched plugin sent one 2005. A normal PM oak produced a structure event and one 2005. Other blocked species need direct BDS checks. |
| Dark oak and pale oak saplings | Tree growth depends on a group of four. The wiki notes a single sapling can accept wasted bone meal. | The isolated dark oak BDS trials sent no 2005 and retained the item. The pinned tree factory has no dark oak implementation, so the plugin does not emit. The 2×2 case and pale oak were not verified. |
| Cherry sapling | Saplings can grow into trees. | The pinned server has no matching native tree growth handler. No effect. BDS state-specific testing remains open. |
| Azalea and flowering azalea | Can grow into trees when space permits. | `NativeVegetation` emits on use. PM attempts random growth. BDS and PM open samples sent 2005. A failed growth attempt need not change the block. |
| Mangrove propagule, mangrove leaves | A planted propagule can grow into a tree. Hanging propagules mature, and leaves can produce hanging propagules. | No matching native fertilizer handlers were found in the pinned source. No effect. Hanging and planted states need separate BDS tests. |

## Flowers, grass and ground cover

| Plant | Vanilla behavior described by the wiki | Algorithm and evidence |
|---|---|---|
| Allium, azure bluet, blue orchid, cornflower, dandelion, lily of the valley, orange tulip, oxeye daisy, pink tulip, poppy, red tulip and white tulip | Bedrock small flowers can spread onto nearby grass. | `SmallFlowers` searches a 7×5×7 area for grass with air above. All 12 sent 2005 in the BDS and PM grass-patch trials. Sparse or covered patches can fail in BDS. PM has no native flower spread, and the plugin only approximates available space. See [the flower audit](SMALL-FLOWERS.md). |
| Open and closed eyeblossom | The [wiki renewable-resource list](https://minecraft.wiki/w/Renewable_resource) describes spreading copies of the variant. | Each variant spread and sent 2005 in three BDS grass-patch trials. The pinned PM block registry has no eyeblossom mapping, so the plugin cannot handle it. The earlier isolated fixture did not spread. |
| Wither rose, torchflower and golden dandelion | Excluded from the wiki's Bedrock small-flower spread rule. | No small-flower effect. Direct BDS checks for these exact states remain open. Torchflower crops are handled separately. |
| Lilac, peony, rose bush and sunflower | Drop the matching flower item without removing the plant. | `TallFlowers` checks the clicked valid half. BDS sent 2005 and consumed one on both halves. PM lacks the native drop and consumption handler, so the plugin emits only the effect. |
| Short grass and fern | A single plant becomes a double plant when space is available. | `NativeVegetation` requires air above. BDS and PM sent 2005. The BDS simulated inventory did not decrement in these samples, so verify consumption with a graphical Survival client. |
| Tall grass and large fern | Already double-height forms. | No direct handler or effect. |
| Pink petals | Add a petal or drop an item when the block is full. | `General` emits on use. BDS sent 2005 in the initial and full-petal samples. PM handles the state and drops. |
| Wildflowers | Add a flower to the block or drop an item at the maximum. | No matching native fertilizer handler in the pinned source. No effect. |
| Firefly bush, bush and red shrub | Can place another matching plant nearby when a suitable location exists. | No matching native fertilizer handlers found in the pinned source. No effect. |
| Short dry grass and tall dry grass | Short dry grass grows taller. Tall dry grass can place short dry grass nearby. | No matching native fertilizer handlers found. No effect. |
| Grass block | Spreads foliage over nearby suitable grass. Bedrock uses a 7×5×7 area, with results affected by biome and position. | `GrassBlock` requires air above the target. BDS and PM open samples sent 2005. The blocked BDS sample did not. The plugin does not select or place foliage. |
| Rooted dirt | Places hanging roots below when space is available. | `DirtBlock` checks air below. BDS sent 2005 and consumed one. PM placed roots but the pinned handler returned false, leaving the Survival inventory unchanged. |
| Pale moss carpet | Raises low side textures next to the carpet. | No matching native fertilizer handler found. No effect. |

## Fungi, vines and Nether blocks

| Plant or block | Vanilla behavior described by the wiki | Algorithm and evidence |
|---|---|---|
| Brown and red mushrooms | Can become huge mushrooms on suitable ground. | PM has no direct mushroom fertilizer handler and the plugin emits nothing. On mycelium, BDS sent 2005 in 5/8 brown and 2/8 red trials. These are small samples, and an event did not always coincide with a changed target. The missing PM handler prevents native growth and consumption. |
| Shelf mushroom | A small shelf mushroom grows into a larger form. | No matching native fertilizer handler found in the pinned source. No effect. BDS was not tested. |
| Crimson and warped fungi | Can grow huge fungi on matching nylium. Use on other ground can waste bone meal. | `NativeVegetation` emits on use. BDS on dirt sent 2005 and consumed one for each fungus. PM consumes the item even when the substrate is wrong and attempts growth only on matching nylium. |
| Weeping and twisting vines | Extend down or up from the tip. | `General` follows the column to the tip and checks replaceable space. BDS open samples sent 2005. Verify additional clicked segments and boundary cases when updating PM. |
| Cave vines | Produce glow berries when absent. | `CaveVines` checks for no berries. BDS and PM samples without berries sent 2005. Existing berries can be harvested first. |
| Glow lichen | Spreads to a neighboring face or block. | `NativeVegetation` requires at least one face. BDS and PM samples sent 2005. PM can return success even when no spread location is found. |
| Crimson and warped nylium | Grow nearby vegetation. Warped nylium can also generate sprouts and twisting vines. | `NativeVegetation` requires air above. PM consumes on use and attempts vegetation. Repeated BDS samples varied, including attempts with no 2005. The plugin does not predict the random vegetation outcome. |
| Netherrack | Converts to nearby crimson or warped nylium when the top permits it. | `NativeVegetation` checks a transparent top and nylium in a 3×3×3 area, matching the pinned PM search. The BDS nearby-nylium sample sent 2005. The dry and blocked samples did not. |
| Pale hanging moss | Extends downward by one block. | No matching native fertilizer handler found. No effect. |
| Moss block and pale moss block | Spread to suitable nearby blocks. Ordinary moss can add plants and carpet. Pale moss can form a patch. | BDS sent 2005 and consumed one for both. No matching PM fertilizer handler was found, so the plugin emits nothing. |
| Crimson roots, warped roots, nether sprouts, nether wart and wart blocks | No direct fertilizer growth listed. | No direct effect. BDS tested roots and wart blocks without an event. |

## Aquatic plants and substrates

| Plant or block | Vanilla behavior described by the wiki | Algorithm and evidence |
|---|---|---|
| Seagrass | A single plant can become tall when water is above. Underwater ground can also generate seagrass. | No native PM fertilizer handler was found for direct use. No direct effect. A valid direct BDS seagrass fixture remains open. |
| Kelp | Extends by one block until its height limit. | No matching native PM handler was found. No effect. Direct underwater BDS use remains unverified. |
| Sea pickle | On coral under sufficiently deep water, the colony can grow and spread to nearby coral. Full or unsuitable colonies can waste bone meal. | BDS sent 2005 and consumed one in the coral fixture. PM has no native direct fertilizer handler, and the plugin emits nothing on direct use. |
| Dirt, coarse dirt, clay, sand, red sand and gravel under water | Bedrock requires two water blocks above the surface, with non-flowing water directly above. Suitable surfaces can generate seagrass and sometimes coral or fans in any biome. | `DirtBlock` and `InWater` accept these substrates when the block above is water, coral, coral fan or sea pickle and has adjacent WATER. They do not check the full depth or source condition. BDS two-layer trials sent 2005 for dirt, coarse dirt, clay and gravel. Sand and red sand did not in those individual trials. Shallow-water samples also varied. PM does not generate aquatic plants or consume the item through these listeners. |
| Coral, coral fans and coral blocks | Can occur as underwater generation or support sea pickles. | No direct fertilizer effect. The substrate approximation accepts some coral and fan types above the ground, including states that may be unsuitable in BDS. |
| Water | A suitable solid surface beneath water can generate plants. | Water is accepted only as the block above a supported substrate. Direct use on water is not handled by the plugin. |
| Big and small dripleaf | Big dripleaf extends. Small dripleaf can form big dripleaf with sufficient space. | `General` checks the head or space above the small plant. BDS and PM samples sent 2005. Placement and blocked variants need more coverage. |

## Other direct-use cases

| Plant | Result |
|---|---|
| Cactus, ordinary vines, nether wart and chorus plant | The wiki lists no direct effect. The BDS cactus, nether wart and chorus-flower controls sent no 2005. The plugin has no listener for these blocks. |
| Other flowers and plants not listed above | No effect is enabled without a matching native handler or a documented approximation. A missing test is not evidence of a vanilla negative. |

## Wasted uses and boundaries

The wiki lists cases where bone meal can be consumed without a visible change, including blocked saplings, mushrooms on unsuitable ground, nether fungi on the wrong nylium, sea pickles without a valid spread location, and seagrass without water above. It also lists growth blocked by the build limit. These descriptions span editions. The isolated dark oak and blocked bamboo BDS fixtures retained the item, while blocked oak and fungi on dirt consumed it. Test the remaining cases on BDS before treating the wiki's waste rules as Bedrock behavior.

The plugin does not spend items or perform growth. Its checks approximate the conditions available in the pinned server. In particular, an underwater effect can occur with only one water layer, and a small-flower effect can occur when BDS random spreading would fail.

## Packet interpretation

The plugin sends `LevelEvent::BONE_MEAL_USE` (2005) with event data 0 at the clicked block. The BDS small-flower and grass-block captures also used data 0. Earlier `standardParticle(0, 0, position)` calls encoded a different particle event. A zero data field does not encode an area radius. The observed packet cannot establish how the graphical client chooses the rendered area. See [the packet comparison](SMALL-FLOWERS.md#single-block-and-area-particles). The plugin does not place surrounding vegetation, so matching packets alone cannot establish identical visuals.

## Follow-up and roadmap

1. Recheck blocked saplings by species and test dark oak and pale oak in valid 2×2 groups. Enable effects only after the corresponding native tree handler exists and BDS behavior is measured.
2. Retest mushrooms, moss, sea pickles, seagrass, kelp, propagules and new flowers when PM adds fertilizer handling. Prefer native outcomes where available, and keep growth and consumption outside the plugin.
3. Revisit the underwater approximation when PM gains waterlogging and aquatic growth. Test source versus flowing water, one versus two water blocks, coral states, biomes and blocked surfaces.
4. Compare a graphical Bedrock client against BDS and PM for sound and single-block versus area rendering. Packet captures alone cannot verify audiovisual parity.
5. Repeat the fixture matrix after a server or protocol update. Keep raw captures private because they can contain account and network details.
