# Bone meal behavior audit

## Scope and evidence

This audit targets Axolotl-PM 5.53.1, PHP 8.4 and the locked server source in [composer.lock](../composer.lock). The reference BDS run used 1.26.71.1. Bedrock Engineering Suite reported protocol 2259 for its 1.26.71 profile. Axolotl-PM reports game version 1.26.70 with the same protocol.

The plugin adds a visual and sound event. Axolotl-PM owns growth, drops and item consumption. The plugin does not implement missing block mechanics. Underwater substrate effects are an explicit approximation retained for shallow-water cases. They can appear even when Axolotl-PM does not grow an aquatic plant or consume bone meal.

The [vanilla audit](VANILLA-BONE-MEAL.md) compares the wiki and algorithms and records additional trials. The [BDS audit](BDS-AUDIT.md) records 102 baseline GameTest fixtures and decoded Suite packets. The [small-flower audit](SMALL-FLOWERS.md) adds 24 fixture variants and repeated trials. The [Axolotl-PM observations](../tests/bds-gametest/axolotl-observations.json) record 60 Survival interactions with the patched local Golem. The [tall-flower follow-up](../tests/bds-gametest/tall-flower-observations.json) adds eight half-specific tests and a control. The small-flower follow-up adds 12 grass-patch interactions and a control. The protocol observer received event 2005 at the target where recorded. No graphical client rendering or audio playback was observed.

## Reading the checklist

The PM run column records a packet check for the listed setup. **P** means event 2005 was received. **N** means it was absent in the tested setup. **S** means source review only. The column describes the pinned native handler and plugin behavior. Consult the BDS audit for the exact BDS fixtures and measured differences. Grouped conditions and untested states still need separate checks.

## Test procedure

1. Use disposable worlds for BDS and Axolotl-PM. Record server, client, protocol, game mode and biome. Run Axolotl-PM once without the plugin and again with it.
2. On each block, test an immature state, a mature state and a blocked growth space where applicable. For two-block plants click each half. For vines click the tip and a lower segment. Use survival mode to measure item consumption.
3. Record block states, item count, dropped items, visible particles and sound separately. For random growth repeat at least 20 times. Record creative mode separately for azalea and nether fungi.
4. Use the [BDS GameTest pack and Suite procedure](BDS-AUDIT.md#reproducing-the-tests) to observe native BDS interactions. The local Suite extension sends block interactions on Axolotl-PM. A Golem capture cannot verify rendering.
5. For underwater tests record depth, biome, substrate, water above and all neighboring water. Compare dry, open water, isolated water and waterlogged blocks. The plugin currently checks only adjacent WATER block IDs.

## Axolotl-PM fixture

The optional fixture is for a disposable world only. It clears blocks at x 262–266, y 99–115, z 262–266 and may place a foundation block at y 98 for sugar cane. Generate chunk 16,16 first and keep only one test player online. Build a new fixture archive with PHP 8.4 and the Phar extension.

~~~sh
php -d phar.readonly=0 tests/build-fixture.php /path/to/BoneMealAuditFixture.phar
~~~

Install the fixture and the plugin on the test server. As an operator, run `bmeaudit WHEAT normal`, click the block with bone meal, then run `bmeaudit state`. Other modes are `mature`, `blocked`, `water`, `rooted` for DIRT and `nylium` for NETHERRACK. The fixture logs interactions and growth events. Some fixtures intentionally bypass placement validation. Use normal placement and the real client for the final vanilla comparison. Remove the fixture after testing.

## Axolotl-PM behavior by block

| Block | PM run | Axolotl-PM 5.53.1 and plugin behavior |
|---|---|---|
| Wheat | P | Crops age up to 7. Effect only below maximum age. |
| Carrots | P | Crops age up to 7. Effect only below maximum age. |
| Potatoes | P | Crops age up to 7. Effect only below maximum age. |
| Beetroots | P | Crops age up to 7. Effect only below maximum age. |
| Cocoa | P | CocoaBlock ages up to 2. Effect only below maximum age. |
| Melon stem | P | Stem uses Crops. Effect only below maximum age. |
| Pumpkin stem | P | Stem uses Crops. Effect only below maximum age. |
| Melon | S | No direct bone meal handler. No effect. |
| Pumpkin | S | No direct bone meal handler. No effect. |
| Sweet berry bush | P | Ages until mature. Mature bushes may be harvested. Effect only below maximum age. |
| Sugar cane | P | Growth starts from the bottom and stops at the native height limit. Effect requires space. |
| Bamboo | P | Native growth checks replaceable space and bamboo height. Effect checks the top and available space. |
| Bamboo sapling | P | Native growth checks replaceable space and bamboo height. Effect checks the top and available space. |
| Cave vines | P | Native handler adds berries when absent. Existing berries are harvested first. Effect only without berries. |
| Twisting vines | P | Native handler extends the tip into replaceable space. Effect requires room at the tip. |
| Weeping vines | P | Native handler extends the tip into replaceable space. Effect requires room at the tip. |
| Torchflower crop | P | Native handler advances its state into a torchflower. Effect enabled. |
| Pitcher crop | P | Native handler advances age or forms a double plant when space permits. Effect checks age and space where applicable. |
| Double pitcher crop | P | Native handler advances age or forms a double plant when space permits. Effect checks age and space where applicable. |
| Pitcher plant | S | No direct bone meal handler. No effect. |
| Torchflower | S | No direct bone meal handler. No effect. |
| Oak sapling | P | TreeFactory supports this type. Effect follows bone meal interaction, including blocked attempts. |
| Birch sapling | P | TreeFactory supports this type. Effect follows bone meal interaction. |
| Acacia sapling | P | TreeFactory supports this type. Effect follows bone meal interaction. |
| Spruce sapling | P | TreeFactory supports this type. Effect follows bone meal interaction. |
| Jungle sapling | P | TreeFactory supports this type. Effect follows bone meal interaction. |
| Dark oak sapling | N | TreeFactory has no dark oak implementation. No player growth event and no effect. |
| Cherry sapling | S | No corresponding native growth handler found in the pinned source. No effect. |
| Mangrove propagule | S | No corresponding native growth handler found in the pinned source. No effect. |
| Pale oak sapling | S | No corresponding native growth handler found in the pinned source. No effect. |
| Mangrove leaves | S | No corresponding native growth handler found in the pinned source. No effect. |
| Azalea | P | Native handler consumes bone meal and attempts tree growth. Effect on use, including failed random attempts. |
| Flowering azalea | P | Native handler consumes bone meal and attempts tree growth. Effect on use, including failed random attempts. |
| Red mushroom | N | No direct native bone meal growth handler. No effect. |
| Brown mushroom | N | No direct native bone meal growth handler. No effect. |
| Crimson fungus | P | Native handler consumes bone meal and may grow on matching nylium. Effect on use. |
| Warped fungus | P | Native handler consumes bone meal and may grow on matching nylium. Effect on use. |
| Allium | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Azure bluet | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Blue orchid | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Cornflower | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Dandelion | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Lily of the valley | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Orange tulip | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Oxeye daisy | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Pink tulip | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Poppy | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Red tulip | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| White tulip | P | BDS spreads flowers onto nearby grass. The plugin emits with available grass space. Axolotl-PM has no native spread handler. |
| Lilac | P | The plugin emits on either valid half. DoublePlant has no native bone meal handler. |
| Peony | P | The plugin emits on either valid half. DoublePlant has no native bone meal handler. |
| Rose bush | P | The plugin emits on either valid half. DoublePlant has no native bone meal handler. |
| Sunflower | P | The plugin emits on either valid half. DoublePlant has no native bone meal handler. |
| Pink petals | P | Native handler adds petals or drops an item at maximum count. Effect on use. |
| Short grass | P | TallGrass converts to a double plant when the space above is air. Effect requires air above. PM names short grass TALL_GRASS. |
| Fern | P | TallGrass converts to a double plant when the space above is air. Effect requires air above. PM names short grass TALL_GRASS. |
| Tall grass, double plant | S | No direct native bone meal handler. No effect. |
| Large fern | S | No direct native bone meal handler. No effect. |
| Bush | S | No matching native bone meal handler found. No effect. |
| Firefly bush | S | No matching native bone meal handler found. No effect. |
| Short dry grass | S | No matching native bone meal handler found. No effect. |
| Tall dry grass | S | No matching native bone meal handler found. No effect. |
| Wildflowers | S | No matching native bone meal handler found. No effect. |
| Leaf litter | S | No matching native bone meal handler found. No effect. |
| Cactus flower | S | No matching native bone meal handler found. No effect. |
| Cactus | S | No matching native bone meal handler found. No effect. |
| Dead bush | S | No matching native bone meal handler found. No effect. |
| Small dripleaf | P | Native handler attempts a big dripleaf structure with room for at least two blocks. Effect checks available space. |
| Big dripleaf head | P | Native handler finds the head and grows if air is above. Effect requires a head and free space. |
| Big dripleaf stem | P | Native handler finds the head and grows if air is above. Effect requires a head and free space. |
| Glow lichen | P | Native handler attempts to spread when faces exist. Effect requires at least one face. |
| Hanging roots | S | No direct native bone meal growth handler found. No effect. |
| Vines | S | No direct native bone meal growth handler found. No effect. |
| Nether wart | S | No direct native bone meal growth handler found. No effect. |
| Chorus flower | S | No direct native bone meal growth handler found. No effect. |
| Chorus plant | S | No direct native bone meal growth handler found. No effect. |
| Crimson roots | S | No direct native bone meal growth handler found. No effect. |
| Warped roots | S | No direct native bone meal growth handler found. No effect. |
| Nether sprouts | S | No direct native bone meal growth handler found. No effect. |
| Nether wart block | S | No direct native bone meal growth handler found. No effect. |
| Warped wart block | S | No direct native bone meal growth handler found. No effect. |
| Grass block | P | Grass consumes bone meal and attempts nearby vegetation if air is above. Effect requires air above. |
| Rooted dirt | P | Dirt places hanging roots when air is below. Effect requires air below. |
| Dirt, dry | N | No native vegetation growth handler. No effect when dry. |
| Coarse dirt, dry | S | No native vegetation growth handler. No effect when dry. |
| Dirt, underwater | P | Approximate effect when aquatic target is above and adjacent WATER is present. No native aquatic growth is added. |
| Coarse dirt, underwater | S | Approximate effect when aquatic target is above and adjacent WATER is present. No native aquatic growth is added. |
| Mud | S | No matching direct native bone meal growth handler found. No effect. |
| Podzol | S | No matching direct native bone meal growth handler found. No effect. |
| Mycelium | S | No matching direct native bone meal growth handler found. No effect. |
| Clay, underwater | P | Approximate effect when the block above is in the aquatic target list and has adjacent WATER. No native aquatic growth is added. |
| Sand, underwater | P | Approximate effect when the block above is in the aquatic target list and has adjacent WATER. No native aquatic growth is added. |
| Red sand, underwater | P | Approximate effect when the block above is in the aquatic target list and has adjacent WATER. No native aquatic growth is added. |
| Gravel, underwater | P | Approximate effect when the block above is in the aquatic target list and has adjacent WATER. No native aquatic growth is added. |
| Crimson nylium | P | Nylium consumes bone meal and attempts vegetation when air is above. Effect requires air above. |
| Warped nylium | P | Nylium consumes bone meal and attempts vegetation when air is above. Effect requires air above. |
| Netherrack | P | Native handler transforms to nylium when nearby nylium exists and the block above is transparent. Effect checks the same 3×3×3 area. |
| Moss block | S | No matching native bone meal handler found. No effect. |
| Pale moss block | S | No matching native bone meal handler found. No effect. |
| Moss carpet | S | No matching native bone meal handler found. No effect. |
| Pale moss carpet | S | No matching native bone meal handler found. No effect. |
| Pale hanging moss | S | No matching native bone meal handler found. No effect. |
| Eyeblossom | S | No matching native bone meal handler found. No effect. |
| Seagrass | S | No matching native block growth handler found. No effect on direct use. |
| Kelp | S | No matching native block growth handler found. No effect on direct use. |
| Sea pickle | N | Native bone meal logic is TODO. Direct use has no effect. It may be an approximate target above a substrate. |
| Live coral block | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. |
| Dead coral block | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. |
| Coral | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. |
| Coral fan | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. |
| Wall coral fan | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. |
| Water | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. |
| Lily pad | S | No direct native bone meal growth handler found. No direct effect. Some coral and water states are accepted above an underwater substrate. |

## Limitations and roadmap

- Effects are sent after the interaction reaches monitor priority and before native block handlers run. Another plugin may cancel a later growth event. Supported saplings emit on interaction, including blocked growth attempts.
- Randomly growing azalea and fungi can consume bone meal without creating a structure. The effect represents the attempted use. The BDS nylium samples vary. See the [measured repeats](BDS-AUDIT.md#results-that-affect-the-plugin) for the observed counts.
- Some native handlers return success or consume an item without a block-growth event. The plugin uses state checks for these cases. It does not reproduce native growth or simulate random outcomes.
- Waterlogged blocks and biome-specific aquatic placement are not modeled. The adjacency check can miss isolated water and can accept a target beside water. Remove or tighten the approximation after native waterlogging and aquatic growth support can be tested.
- The four tall flowers emit effects only. Their item consumption and drops await native support. Revisit the listener when Axolotl-PM implements fertilizer handling for double plants.
- Small flowers emit when nearby grass has space. The plugin does not reproduce random spreading. Revisit this check when Axolotl-PM implements native spreading. See the [small-flower audit](SMALL-FLOWERS.md).
- When Axolotl-PM adds sea pickles, seagrass, kelp, moss, new flowers or additional saplings, inspect the new block mappings and fertilizer handlers. Add effects after the corresponding native behavior exists, except for the documented flower and underwater approximations.
- The pinned rooted-dirt handler places hanging roots and returns false after decrementing its local item copy. The Survival fixture retained 64 bone meal while BDS consumed one. Report and retest this behavior upstream.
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
