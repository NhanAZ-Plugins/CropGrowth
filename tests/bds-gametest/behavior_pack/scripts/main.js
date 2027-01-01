import * as GameTest from "@minecraft/server-gametest";
import { ItemStack, BlockPermutation, GameMode } from "@minecraft/server";

const cases = [
 ["lilacupper","lilac","grass_block",false,"upperflower"],
 ["peonyupper","peony","grass_block",false,"upperflower"],
 ["rosebushupper","rose_bush","grass_block",false,"upperflower"],
 ["sunflowerupper","sunflower","grass_block",false,"upperflower"],
 ["coarsewater","coarse_dirt","stone",true,"water"],
 ["mudwater","mud","stone",true,"water"],
 ["podzolwater","podzol","stone",true,"water"],
 ["myceliumwater","mycelium","stone",true,"water"],
 ["muddry","mud","dirt",true,""],
 ["podzoldry","podzol","dirt",true,""],
 ["myceliumdry","mycelium","dirt",true,""],
 ["sanddry","sand","stone",true,""],
 ["redsanddry","red_sand","stone",true,""],
 ["graveldry","gravel","stone",true,""],
 ["claydry","clay","stone",true,""],
 ["warpedblocked","warped_nylium","netherrack",true,"sideblocked"],
 ["wheat","wheat","farmland",false,""],
 ["carrots","carrots","farmland",false,""],
 ["potatoes","potatoes","farmland",false,""],
 ["beetroot","beetroot|beetroots","farmland",false,""],
 ["melonstem","melon_stem","farmland",false,""],
 ["pumpkinstem","pumpkin_stem","farmland",false,""],
 ["cocoa","cocoa","dirt",false,"log"],
 ["berries","sweet_berry_bush","dirt",false,""],
 ["bamboo","bamboo","dirt",false,""],
 ["bamboosapling","bamboo_sapling","dirt",false,""],
 ["cavevines","cave_vines|cave_vines_body_with_berries","stone",false,"hang45"],
 ["twistingvines","twisting_vines","netherrack",false,""],
 ["pitchercrop","pitcher_crop","farmland",false,""],
 ["oak","oak_sapling|sapling","dirt",false,""],
 ["birch","birch_sapling","dirt",false,""],
 ["acacia","acacia_sapling","dirt",false,""],
 ["spruce","spruce_sapling","dirt",false,""],
 ["jungle","jungle_sapling","dirt",false,""],
 ["darkoak","dark_oak_sapling","dirt",false,""],
 ["azalea","azalea","dirt",false,""],
 ["floweringazalea","flowering_azalea","dirt",false,""],
 ["redmushroom","red_mushroom","mycelium",false,""],
 ["brownmushroom","brown_mushroom","mycelium",false,""],
 ["crimsonfungus","crimson_fungus","crimson_nylium",false,""],
 ["warpedfungus","warped_fungus","warped_nylium",false,""],
 ["allium","allium","grass_block",false,""],
 ["azurebluet","azure_bluet","grass_block",false,""],
 ["blueorchid","blue_orchid","grass_block",false,""],
 ["cornflower","cornflower","grass_block",false,""],
 ["dandelion","dandelion","grass_block",false,""],
 ["lilyofthevalley","lily_of_the_valley","grass_block",false,""],
 ["orangetulip","orange_tulip","grass_block",false,""],
 ["oxeyedaisy","oxeye_daisy","grass_block",false,""],
 ["pinktulip","pink_tulip","grass_block",false,""],
 ["poppy","poppy","grass_block",false,""],
 ["redtulip","red_tulip","grass_block",false,""],
 ["whitetulip","white_tulip","grass_block",false,""],
 ["lilac","lilac","grass_block",false,""],
 ["peony","peony","grass_block",false,""],
 ["rosebush","rose_bush","grass_block",false,""],
 ["sunflower","sunflower","grass_block",false,""],
 ["pinkpetals","pink_petals","grass_block",false,""],
 ["shortgrass","short_grass|tallgrass|grass","grass_block",false,""],
 ["fern","fern","grass_block",false,""],
 ["bigdripleaf","big_dripleaf","clay",false,"water"],
 ["glowlichen","glow_lichen","stone",false,"lichen"],
 ["grassblock","grass_block","dirt",true,""],
 ["dirt","dirt","dirt",true,""],
 ["crimsonnylium","crimson_nylium","netherrack",true,""],
 ["warpednylium","warped_nylium","netherrack",true,""],
 ["netherrack","netherrack","netherrack",true,"nylium"],
 ["claywater","clay","stone",true,"water"],
 ["sandwater","sand","stone",true,"water"],
 ["redsandwater","red_sand","stone",true,"water"],
 ["gravelwater","gravel","stone",true,"water"],
 ["dirtwater","dirt","stone",true,"water"],
 ["moss","moss_block","stone",true,""],
 ["netherwart","nether_wart","soul_sand",false,""],
 ["rooteddirt","dirt_with_roots","air",true,""],
 ["torchflower","torchflower_crop","farmland",false,"thin"],
 ["seapickle","sea_pickle","tube_coral_block",false,"aquatic"],
 ["coarsedirt","coarse_dirt","dirt",true,""],
 ["wheatmature","wheat","farmland",false,"mature"],
 ["carrotsmature","carrots","farmland",false,"mature"],
 ["potatoesmature","potatoes","farmland",false,"mature"],
 ["melonmature","melon_stem","farmland",false,"mature"],
 ["pumpkinmature","pumpkin_stem","farmland",false,"mature"],
 ["berriesmature","sweet_berry_bush","dirt",false,"mature"],
 ["palemoss","pale_moss_block","stone",true,""],
 ["eyeblossom","open_eyeblossom","grass_block",false,""],
 ["hangingroots","hanging_roots","air",false,"hangthin"],
 ["crimsonroots","crimson_roots","crimson_nylium",false,""],
 ["warpedroots","warped_roots","warped_nylium",false,""],
 ["netherwartblock","nether_wart_block","stone",true,""],
 ["warpedwartblock","warped_wart_block","stone",true,""],
 ["chorusflower","chorus_flower","end_stone",false,""],
 ["sugarcane","reeds","sand",false,"cane"],
 ["cactus","cactus","sand",false,"thin"],
 ["smalldripleaf","small_dripleaf_block","clay",false,"small"],
 ["petalsmax","pink_petals","grass_block",false,"petalsmax"],
 ["beetrootmax","beetroot","farmland",false,"beetmax"],
 ["netherrackdry","netherrack","netherrack",true,""],
 ["bambooblocked","bamboo","dirt",false,"blocked"],
 ["grassblocked","grass_block","dirt",true,"sideblocked"],
 ["crimsonblocked","crimson_nylium","netherrack",true,"sideblocked"],
 ["weepingvines","weeping_vines","air",false,"hang45"]
];

function resolveId(list) {
 for (const id of list.split("|")) {
  try { return BlockPermutation.resolve("minecraft:"+id); } catch {}
 }
 throw Error("Unknown block "+list);
}
function reg([name,id,support,solid=false,special=""]) {
 GameTest.register("bme",name,test=>{
  try {
   const dim=test.getDimension(), pos=(x,y,z)=>test.worldBlockLocation({x,y,z});
   const put=(x,y,z,t)=>dim.getBlock(pos(x,y,z)).setType("minecraft:"+t);
   for(let x=1;x<=6;x++) for(let z=1;z<=6;z++) {put(x,0,z,"stone");put(x,1,z,"stone");}
   put(3,1,3,support);
   if(solid && special!=="sideblocked") put(3,2,4,"stone");
   if(special==="log") put(4,2,3,"jungle_log");
   if(special==="cane") put(4,1,3,"water");
   if(special==="hangthin" || special==="hang45") put(3,3,3,"netherrack");
   if(special==="sideblocked") put(3,3,3,"stone");
   if(special==="blocked") put(3,3,3,"stone");
   if(special==="nylium") put(4,2,3,"crimson_nylium");
   if(special==="water") {put(3,3,3,"water");put(4,3,3,"water");put(2,3,3,"water");}
   const p=pos(3,special==="upperflower"?3:2,3), b=dim.getBlock(p);
   if(special==="upperflower") {
    const bottom=dim.getBlock(pos(3,2,3));
    bottom.setPermutation(resolveId(id));
    b.setPermutation(bottom.permutation.withState("upper_block_bit",true));
   } else b.setPermutation(resolveId(id));
   if(special==="small") {let st=b.permutation.getAllStates(); if("upper_block_bit" in st) {b.setPermutation(b.permutation.withState("upper_block_bit",false)); dim.getBlock(pos(3,3,3)).setPermutation(b.permutation.withState("upper_block_bit",true));}}
   if(special==="petalsmax" && "growth" in b.permutation.getAllStates()) b.setPermutation(b.permutation.withState("growth",3));
   if(special==="beetmax") b.setPermutation(b.permutation.withState("growth",7));
   if(special==="water") {put(3,3,3,"water");put(4,3,3,"water");put(2,3,3,"water");}
   if(special==="aquatic") {try {b.setWaterlogged(true);} catch {} put(4,2,3,"water");put(2,2,3,"water");put(3,3,3,"water");}
   if(special==="mature") {
    const st=b.permutation.getAllStates();
    if(special==="mature" && "growth" in st) b.setPermutation(b.permutation.withState("growth",name==="berriesmature"?3:7));
   }
   if(special==="lichen") {
    try { b.setPermutation(BlockPermutation.resolve("minecraft:glow_lichen",{multi_face_direction_bits:1})); } catch {}
   }
   const player=test.spawnSimulatedPlayer({x:3,y:solid?3:2,z:4},"BMEAudit",GameMode.survival);
   const low=(["sideblocked","hang45"].includes(special));
   if(low) {put(3,1,5,"air");if(special.startsWith("hang") && special!=="hangthin") {put(3,1,4,"air");put(3,0,4,"air");put(3,0,5,"air");put(3,-1,4,"stone");put(3,-1,5,"stone");}}
   const precise=["thin","cane","hangthin","aquatic","upper","sideblocked"].includes(special);
   player.teleport({x:p.x+.5,y:p.y+(special==="upperflower"?-1:special.startsWith("hang") && special!=="hangthin"?-2:low?-1:solid?1:0),z:p.z+(special.startsWith("hang") && special!=="hangthin"?1.5:precise?2.5:1.5)});
   test.runAtTickTime(5,()=>{
    try {
     const item=new ItemStack("minecraft:bone_meal",64);
     player.setItem(item,0,true);

     test.runAfterDelay(2,()=>{
      try {
       player.setRotation({x:special==="upperflower"?10:special==="hangthin"?29:special==="hang15"?-15:special==="hang30"?-30:special==="hang45"?-45:low ? 0 : precise ? 40 : solid ? 58 : 53,y:180});
       const before=b.typeId+JSON.stringify(b.permutation.getAllStates());
       let hit; try {hit=player.getBlockFromViewDirection({maxDistance:5})?.block?.location;}catch{}
       if(!hit || hit.x!==p.x || hit.y!==p.y || hit.z!==p.z) {
        throw Error("Target not in view: "+JSON.stringify(hit));
       }
       const itemsBefore=dim.getEntities({type:"minecraft:item",location:p,maxDistance:5}).length;
       const used=player.interact();
       test.runAfterDelay(5,()=>{
        const stack=player.getComponent("minecraft:inventory")?.container?.getItem(0);
        const after=b.typeId+JSON.stringify(b.permutation.getAllStates());
        const changes=[];
        for(let x=1;x<=5;x++) for(let z=1;z<=5;z++) for(let y=2;y<=4;y++){
         const v=dim.getBlock(pos(x,y,z));
         if(v && !["minecraft:air","minecraft:stone","minecraft:water","minecraft:farmland","minecraft:dirt","minecraft:grass_block"].includes(v.typeId)) changes.push(v.typeId);
        }
        console.warn("BME_RESULT "+JSON.stringify({name,p,hit,loc:player.location,view:player.getViewDirection(),used,count:stack?.amount??0,items:dim.getEntities({type:"minecraft:item",location:p,maxDistance:5}).length-itemsBefore,before,after,near:[...new Set(changes)]}));
        player.disconnect();test.succeed();
       });
      } catch(e) {console.warn("BME_ERROR "+name+" "+String(e));player.disconnect();test.fail(String(e));}
     });
    } catch(e) {console.warn("BME_ERROR "+name+" "+String(e));player.disconnect();test.fail(String(e));}
   });
  } catch(e) {console.warn("BME_ERROR "+name+" "+String(e));test.fail(String(e));}
 }).structureName("bme:empty").maxTicks(100);
}
for(const c of cases) reg(c);
console.warn("BME_GAMETEST ready "+cases.length);
