# Bone meal behavior audit

## Scope and evidence

This audit targets Axolotl-PM 5.53.1, PHP 8.4 and the locked server source in [composer.lock](../composer.lock). The reference BDS run used 1.26.71.1. Bedrock Engineering Suite reported protocol 2259 for its 1.26.71 profile. Axolotl-PM reports game version 1.26.70 with the same protocol.

The plugin adds a visual and sound event. Axolotl-PM owns growth, drops and item consumption. The plugin does not implement missing block mechanics. Underwater substrate effects are an explicit approximation retained for shallow-water cases. They can appear even when Axolotl-PM does not grow an aquatic plant or consume bone meal.

The BDS connection succeeded and the Suite captured protocol traffic. Synthetic block interactions on BDS did not change the test wheat block. BDS growth, particle and sound parity remain unverified. A real Bedrock client interaction and a visual check are still needed. No client rendering was observed by the protocol-only Golem.

On Axolotl-PM, the Suite Golem was extended locally for this audit to send block interactions using observed inventory and block IDs. The extension was not included in the plugin. The final plugin was tested on a disposable server. Captured decoded server-to-client LevelEvent packets with event ID 2005 were matched to interaction logs by timestamp and position. ID 2005 is documented by the protocol library as sound plus green particles. The old generic particle event 16384 was absent in the final capture. A received packet does not establish what a graphical client rendered.

## Reading the checklist

Each row is a separate manual BDS check. Tick it after observing the actual client. The PM run column records the synthetic Axolotl-PM packet check. **P** means a 2005 packet was received in the tested setup. **N** means no 2005 packet was received in that setup. **S** means source review only. These results do not establish successful growth or item consumption. The final column describes plugin behavior and relevant server conditions. Grouped conditions still require separate tests for each state.

## Test procedure

1. Use disposable worlds for BDS and Axolotl-PM. Record server, client, protocol, game mode and biome. Run Axolotl-PM once without the plugin and again with it.
2. On each block, test an immature state, a mature state and a blocked growth space where applicable. For two-block plants click each half. For vines click the tip and a lower segment. Use survival mode to measure item consumption.
3. Record block states, item count, dropped items, visible particles and sound separately. For random growth repeat at least 20 times. Record creative mode separately for azalea and nether fungi.
4. Use [Bedrock Engineering Suite](https://github.com/NhanAZ/BedrockEngineeringSuite) as a proxy for a real client, or use its Golem for supported scenarios. Capture decoded LevelEvent and block updates in both directions. A Golem packet capture cannot verify rendering. The released Golem does not expose block clicking in the tested version.
5. For underwater tests record depth, biome, substrate, water above and all neighboring water. Compare dry, open water, isolated water and waterlogged blocks. The plugin currently checks only adjacent WATER block IDs.

## Axolotl-PM fixture

The optional fixture is for a disposable world only. It clears blocks at x 262–266, y 99–115, z 262–266. Generate chunk 16,16 first and keep only one test player online. Build a new fixture archive with PHP 8.4 and the Phar extension.

~~~sh
php -d phar.readonly=0 tests/build-fixture.php /path/to/BoneMealAuditFixture.phar
~~~

Install the fixture and the plugin on the test server. As an operator, run `bmeaudit WHEAT normal`, click the block with bone meal, then run `bmeaudit state`. Other modes are `mature`, `blocked`, `water`, `rooted` for DIRT and `nylium` for NETHERRACK. The fixture logs interactions and growth events. Some fixtures intentionally bypass placement validation. Use normal placement and the real client for the final vanilla comparison. Remove the fixture after testing.

## Block checklist

| BDS checked | Block | PM run | Axolotl-PM 5.53.1 and plugin behavior | BDS check |
|---|---|---|---|---|
| [ ] | Wheat | P | Crops age up to 7. Effect only below maximum age. | Check age and mature state |
| [ ] | Carrots | P | Crops age up to 7. Effect only below maximum age. | Check age and mature state |
| [ ] | Potatoes | P | Crops age up to 7. Effect only below maximum age. | Check age and mature state |
| [ ] | Beetroots | P | Crops age up to 7. Effect only below maximum age. | Check age and mature state |
| [ ] | Cocoa | P | CocoaBlock ages up to 2. Effect only below maximum age. | Check pod age |
| [ ] | Melon stem | S | Stem uses Crops. Effect only below maximum age. | Check mature stem and fruit separately |
| [ ] | Pumpkin stem | S | Stem uses Crops. Effect only below maximum age. | Check mature stem and fruit separately |
| [ ] | Melon | S | No direct bone meal handler. No effect. | Click the fruit directly |
| [ ] | Pumpkin | S | No direct bone meal handler. No effect. | Click the fruit directly |
| [ ] | Sweet berry bush | P | Ages until mature. Mature bushes may be harvested. Effect only below maximum age. | Check growth and berry harvest |
| [ ] | Sugar cane | P | Growth starts from the bottom and stops at the native height limit. Effect requires space. | Test heights 1–3 |
| [ ] | Bamboo | P | Native growth checks replaceable space and bamboo height. Effect checks the top and available space. | Test a blocked top and maximum height |
| [ ] | Bamboo sapling | P | Native growth checks replaceable space and bamboo height. Effect checks the top and available space. | Test a blocked top and maximum height |
| [ ] | Cave vines | P | Native handler adds berries when absent. Existing berries are harvested first. Effect only without berries. | Check empty and berry-bearing vines |
| [ ] | Twisting vines | P | Native handler extends the tip into replaceable space. Effect requires room at the tip. | Test both directions and blocked tips |
| [ ] | Weeping vines | N | Native handler extends the tip into replaceable space. Effect requires room at the tip. | Test both directions and blocked tips |
| [ ] | Torchflower crop | P | Native handler advances its state into a torchflower. Effect enabled. | Check both crop states |
| [ ] | Pitcher crop | P | Native handler advances age or forms a double plant when space permits. Effect checks age and space where applicable. | Check both halves and the transition |
| [ ] | Double pitcher crop | P | Native handler advances age or forms a double plant when space permits. Effect checks age and space where applicable. | Check both halves and the transition |
| [ ] | Pitcher plant | S | No direct bone meal handler. No effect. | Click the mature plant |
| [ ] | Torchflower | S | No direct bone meal handler. No effect. | Click the mature plant |
| [ ] | Oak sapling | P | TreeFactory supports this type. Effect follows a player StructureGrowEvent. | Check clear and obstructed space |
| [ ] | Birch sapling | S | TreeFactory supports this type. Effect follows a player StructureGrowEvent. | Check clear and obstructed space |
| [ ] | Acacia sapling | S | TreeFactory supports this type. Effect follows a player StructureGrowEvent. | Check clear and obstructed space |
| [ ] | Spruce sapling | S | TreeFactory supports this type. Effect follows a player StructureGrowEvent. | Check clear and obstructed space |
| [ ] | Jungle sapling | S | TreeFactory supports this type. Effect follows a player StructureGrowEvent. | Check clear and obstructed space |
| [ ] | Dark oak sapling | N | TreeFactory has no dark oak implementation. No player growth event and no effect. | Check a single sapling and a 2×2 group |
| [ ] | Cherry sapling | S | No corresponding native growth handler found in the pinned source. No effect. | Check the applicable block or state |
| [ ] | Mangrove propagule | S | No corresponding native growth handler found in the pinned source. No effect. | Check the applicable block or state |
| [ ] | Pale oak sapling | S | No corresponding native growth handler found in the pinned source. No effect. | Check the applicable block or state |
| [ ] | Mangrove leaves | S | No corresponding native growth handler found in the pinned source. No effect. | Check the applicable block or state |
| [ ] | Azalea | P | Native handler consumes bone meal and attempts tree growth. Effect on use, including failed random attempts. | Repeat in survival and creative |
| [ ] | Flowering azalea | P | Native handler consumes bone meal and attempts tree growth. Effect on use, including failed random attempts. | Repeat in survival and creative |
| [ ] | Red mushroom | N | No direct native bone meal growth handler. No effect. | Check open and blocked space |
| [ ] | Brown mushroom | S | No direct native bone meal growth handler. No effect. | Check open and blocked space |
| [ ] | Crimson fungus | P | Native handler consumes bone meal and may grow on matching nylium. Effect on use. | Check matching and wrong nylium |
| [ ] | Warped fungus | P | Native handler consumes bone meal and may grow on matching nylium. Effect on use. | Check matching and wrong nylium |
| [ ] | Allium | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Azure bluet | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Blue orchid | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Cornflower | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Dandelion | N | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Lily of the valley | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Orange tulip | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Oxeye daisy | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Pink tulip | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Poppy | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Red tulip | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | White tulip | S | Flower has no direct bone meal handler. No effect. | Click the flower directly |
| [ ] | Lilac | S | DoublePlant has no direct bone meal handler. No effect. | Click both halves and check drops |
| [ ] | Peony | S | DoublePlant has no direct bone meal handler. No effect. | Click both halves and check drops |
| [ ] | Rose bush | S | DoublePlant has no direct bone meal handler. No effect. | Click both halves and check drops |
| [ ] | Sunflower | N | DoublePlant has no direct bone meal handler. No effect. | Click both halves and check drops |
| [ ] | Pink petals | P | Native handler adds petals or drops an item at maximum count. Effect on use. | Check counts 1–4 and drops |
| [ ] | Short grass | P | TallGrass converts to a double plant when the space above is air. Effect requires air above. PM names short grass TALL_GRASS. | Check clear and blocked space |
| [ ] | Fern | P | TallGrass converts to a double plant when the space above is air. Effect requires air above. PM names short grass TALL_GRASS. | Check clear and blocked space |
| [ ] | Tall grass, double plant | S | No direct native bone meal handler. No effect. | Click both halves |
| [ ] | Large fern | S | No direct native bone meal handler. No effect. | Click both halves |
| [ ] | Bush | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Firefly bush | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Short dry grass | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Tall dry grass | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Wildflowers | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Leaf litter | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Cactus flower | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Cactus | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Dead bush | S | No matching native bone meal handler found. No effect. | Check the block and any dropped items |
| [ ] | Small dripleaf | P | Native handler attempts a big dripleaf structure with room for at least two blocks. Effect checks available space. | Check clear and obstructed space |
| [ ] | Big dripleaf head | P | Native handler finds the head and grows if air is above. Effect requires a head and free space. | Click the head and stem separately |
| [ ] | Big dripleaf stem | N | Native handler finds the head and grows if air is above. Effect requires a head and free space. | Click the head and stem separately |
| [ ] | Glow lichen | P | Native handler attempts to spread when faces exist. Effect requires at least one face. | Check an open face and a blocked spread |
| [ ] | Hanging roots | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Vines | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Nether wart | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Chorus flower | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Chorus plant | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Crimson roots | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Warped roots | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Nether sprouts | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Nether wart block | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Warped wart block | S | No direct native bone meal growth handler found. No effect. | Click directly and record any changes |
| [ ] | Grass block | P | Grass consumes bone meal and attempts nearby vegetation if air is above. Effect requires air above. | Check biome and surrounding vegetation |
| [ ] | Rooted dirt | P | Dirt places hanging roots when air is below. Effect requires air below. | Check clear and blocked space below |
| [ ] | Dirt, dry | S | No native vegetation growth handler. No effect when dry. | Click directly |
| [ ] | Coarse dirt, dry | S | No native vegetation growth handler. No effect when dry. | Click directly |
| [ ] | Dirt, underwater | P | Approximate effect when aquatic target is above and adjacent WATER is present. No native aquatic growth is added. | Check water depth and item consumption |
| [ ] | Coarse dirt, underwater | S | Approximate effect when aquatic target is above and adjacent WATER is present. No native aquatic growth is added. | Check water depth and item consumption |
| [ ] | Mud | S | No matching direct native bone meal growth handler found. No effect. | Check on land and underwater |
| [ ] | Podzol | S | No matching direct native bone meal growth handler found. No effect. | Check on land and underwater |
| [ ] | Mycelium | S | No matching direct native bone meal growth handler found. No effect. | Check on land and underwater |
| [ ] | Clay, underwater | P | Approximate effect when the block above is in the aquatic target list and has adjacent WATER. No native aquatic growth is added. | Check shallow water and dry controls |
| [ ] | Sand, underwater | P | Approximate effect when the block above is in the aquatic target list and has adjacent WATER. No native aquatic growth is added. | Check shallow water and dry controls |
| [ ] | Red sand, underwater | P | Approximate effect when the block above is in the aquatic target list and has adjacent WATER. No native aquatic growth is added. | Check shallow water and dry controls |
| [ ] | Gravel, underwater | P | Approximate effect when the block above is in the aquatic target list and has adjacent WATER. No native aquatic growth is added. | Check shallow water and dry controls |
| [ ] | Crimson nylium | P | Nylium consumes bone meal and attempts vegetation when air is above. Effect requires air above. | Check vegetation and blocked space |
| [ ] | Warped nylium | P | Nylium consumes bone meal and attempts vegetation when air is above. Effect requires air above. | Check vegetation and blocked space |
| [ ] | Netherrack | P | Native handler transforms to nylium when nearby nylium exists and the block above is transparent. Effect checks the same 3×3×3 area. | Check each nylium and a no-nylium control |
| [ ] | Moss block | S | No matching native bone meal handler found. No effect. | Check each block and state |
| [ ] | Pale moss block | S | No matching native bone meal handler found. No effect. | Check each block and state |
| [ ] | Moss carpet | S | No matching native bone meal handler found. No effect. | Check each block and state |
| [ ] | Pale moss carpet | S | No matching native bone meal handler found. No effect. | Check each block and state |
| [ ] | Pale hanging moss | S | No matching native bone meal handler found. No effect. | Check each block and state |
| [ ] | Eyeblossom | S | No matching native bone meal handler found. No effect. | Check each block and state |
| [ ] | Seagrass | S | No matching native block growth handler found. No effect on direct use. | Check under the water surface |
| [ ] | Kelp | S | No matching native block growth handler found. No effect on direct use. | Check under the water surface |
| [ ] | Sea pickle | N | Native bone meal logic is TODO. Direct use has no effect. It may be an approximate target above a substrate. | Check live coral and other supports |
| [ ] | Live coral block | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. | Check direct use and substrate use separately |
| [ ] | Dead coral block | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. | Check direct use and substrate use separately |
| [ ] | Coral | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. | Check direct use and substrate use separately |
| [ ] | Coral fan | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. | Check direct use and substrate use separately |
| [ ] | Wall coral fan | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. | Check direct use and substrate use separately |
| [ ] | Water | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. | Check direct use and substrate use separately |
| [ ] | Lily pad | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. | Check direct use and substrate use separately |

## Limitations and roadmap

- Effects are sent after the interaction reaches monitor priority and before most native block handlers run. Another plugin may cancel a later growth event. Saplings use the player structure-growth event and avoid emitting for failed or cancelled growth.
- Randomly growing azalea and fungi can consume bone meal without creating a structure. The effect represents the attempted use. Exact BDS failure effects still need client verification.
- Some native handlers return success or consume an item without a block-growth event. The plugin uses state checks for these cases. It does not reproduce native growth or simulate random outcomes.
- Waterlogged blocks and biome-specific aquatic placement are not modeled. The adjacency check can miss isolated water and can accept a target beside water. Remove or tighten the approximation after native waterlogging and aquatic growth support can be tested.
- When Axolotl-PM adds sea pickles, seagrass, kelp, moss, new flowers or additional saplings, inspect the new block mappings and fertilizer handlers. Add effects only after the corresponding native behavior exists, except for the documented underwater approximation.
- Re-run the checklist after updating Axolotl-PM or Bedrock protocol versions. Capture a real BDS interaction for each disputed case and compare packet positions, sound, item count and world changes. Keep captures private because they can contain account and network information.

## References

- [Pinned Axolotl-PM block source](https://github.com/axolotl-pm/PocketMine-MP/tree/04cc0412351250f0b8c818d21b480fd5a4d0c577/src/block)
- [Pinned tree factory](https://github.com/axolotl-pm/PocketMine-MP/blob/04cc0412351250f0b8c818d21b480fd5a4d0c577/src/world/generator/object/TreeFactory.php)
- [Bedrock Engineering Suite](https://github.com/NhanAZ/BedrockEngineeringSuite)
- [Mojang Caves and Cliffs Bedrock notes](https://www.minecraft.net/en-us/article/caves---cliffs--part-i-out-today-bedrock)
- [Mojang Bedrock 1.21.70 notes](https://www.minecraft.net/en-us/article/minecraft-1-21-70-bedrock-changelog)
- [Mojang Bedrock 1.21.60 notes](https://www.minecraft.net/en-us/article/minecraft-1-21-60-bedrock-changelog)
- [Mojang Pale Garden notes](https://www.minecraft.net/en-us/article/the-pale-garden)
- [Mojang Bedrock 26.30 notes](https://feedback.minecraft.net/hc/en-us/articles/46570672409997-Minecraft-Bedrock-Edition-26-30-Changelog-Chaos-Cubed)
