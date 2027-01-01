<?php

declare(strict_types=1);

namespace BoneMealAuditFixture;

use pocketmine\block\DoublePlant;
use pocketmine\block\GlowLichen;
use pocketmine\block\utils\Ageable;
use pocketmine\block\utils\DirtType;
use pocketmine\block\VanillaBlocks;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\event\block\BlockGrowEvent;
use pocketmine\event\block\StructureGrowEvent;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\item\VanillaItems;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pocketmine\plugin\PluginBase;

/** Disposable-world test fixture. Never install on a production server. */
final class Fixture extends PluginBase implements Listener {

	private const BLOCKS = [
		"WHEAT", "CARROTS", "POTATOES", "BEETROOTS", "COCOA_POD", "MELON_STEM", "PUMPKIN_STEM",
		"SWEET_BERRY_BUSH", "SUGARCANE", "BAMBOO", "BAMBOO_SAPLING", "CAVE_VINES", "TWISTING_VINES",
		"WEEPING_VINES", "TORCHFLOWER_CROP", "PITCHER_CROP", "DOUBLE_PITCHER_CROP", "PINK_PETALS",
		"OAK_SAPLING", "BIRCH_SAPLING", "ACACIA_SAPLING", "JUNGLE_SAPLING", "SPRUCE_SAPLING", "DARK_OAK_SAPLING",
		"AZALEA", "FLOWERING_AZALEA", "CRIMSON_FUNGUS", "WARPED_FUNGUS", "GLOW_LICHEN", "TALL_GRASS", "FERN",
		"SMALL_DRIPLEAF", "BIG_DRIPLEAF_HEAD", "BIG_DRIPLEAF_STEM", "GRASS", "DIRT", "NETHERRACK",
		"CRIMSON_NYLIUM", "WARPED_NYLIUM", "SAND", "RED_SAND", "GRAVEL", "CLAY", "SEA_PICKLE",
		"RED_MUSHROOM", "BROWN_MUSHROOM", "ALLIUM", "AZURE_BLUET", "BLUE_ORCHID", "CORNFLOWER", "DANDELION",
		"LILY_OF_THE_VALLEY", "ORANGE_TULIP", "OXEYE_DAISY", "PINK_TULIP", "POPPY", "RED_TULIP", "WHITE_TULIP",
		"LILAC", "PEONY", "ROSE_BUSH", "SUNFLOWER"
	];

	protected function onEnable() : void {
		$this->getServer()->getPluginManager()->registerEvents($this, $this);
	}

	public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool {
		$player = $this->getServer()->getOnlinePlayers()[array_key_first($this->getServer()->getOnlinePlayers())] ?? null;
		if ($player === null) {
			$sender->sendMessage("A test player must be online.");
			return true;
		}
		$world = $player->getWorld();
		$target = new Vector3(264, 100, 264);
		if (($args[0] ?? "") === "state") {
			$block = $world->getBlock($target);
			$sender->sendMessage("Target: " . $block->getName() . " state=" . $block->getStateId() .
				" bone_meal=" . $player->getInventory()->getItem(0)->getCount());
			return true;
		}
		$name = strtoupper($args[0] ?? "");
		$mode = $args[1] ?? "normal";
		if (!in_array($name, self::BLOCKS, true) || !in_array($mode, ["normal", "mature", "blocked", "water", "rooted", "nylium", "flowerpatch"], true)) {
			$sender->sendMessage("Usage: bmeaudit <block> [normal|mature|blocked|water|rooted|nylium|flowerpatch] or bmeaudit state");
			return true;
		}
		if ($world->loadChunk(16, 16) === null) {
			$sender->sendMessage("Generate chunk 16,16 in the disposable world first.");
			return true;
		}
		for ($x = 262; $x <= 266; ++$x) {
			for ($z = 262; $z <= 266; ++$z) {
				for ($y = 99; $y <= 115; ++$y) {
					$world->setBlock(new Vector3($x, $y, $z), VanillaBlocks::AIR(), false);
				}
				$world->setBlock(new Vector3($x, 99, $z), VanillaBlocks::STONE(), false);
			}
		}
		$support = match ($name) {
			"WHEAT", "CARROTS", "POTATOES", "BEETROOTS", "MELON_STEM", "PUMPKIN_STEM", "PITCHER_CROP", "TORCHFLOWER_CROP" => VanillaBlocks::FARMLAND(),
			"SUGARCANE" => VanillaBlocks::SAND(),
			"SMALL_DRIPLEAF", "BIG_DRIPLEAF_HEAD", "BIG_DRIPLEAF_STEM" => VanillaBlocks::CLAY(),
			"TWISTING_VINES" => VanillaBlocks::NETHERRACK(),
			"WEEPING_VINES" => VanillaBlocks::AIR(),
			"CRIMSON_FUNGUS" => VanillaBlocks::CRIMSON_NYLIUM(),
			"WARPED_FUNGUS" => VanillaBlocks::WARPED_NYLIUM(),
			default => VanillaBlocks::DIRT()
		};
		$world->setBlock($target->down(), $support, false);
		if ($mode === "flowerpatch") {
			for ($x = -1; $x <= 1; ++$x) {
				for ($z = -1; $z <= 1; ++$z) {
					$world->setBlock($target->add($x, -1, $z), VanillaBlocks::GRASS(), false);
				}
			}
		}
		if ($name === "COCOA_POD") {
			$world->setBlock($target->south(), VanillaBlocks::JUNGLE_LOG(), false);
		} elseif ($name === "SUGARCANE") {
			$world->setBlock($target->down()->down(), VanillaBlocks::STONE(), false);
			$world->setBlock($target->down()->west(), VanillaBlocks::WATER(), false);
		} elseif ($name === "CAVE_VINES" || $name === "WEEPING_VINES") {
			$world->setBlock($target->up(), VanillaBlocks::NETHERRACK(), false);
		} elseif ($name === "BIG_DRIPLEAF_STEM") {
			$world->setBlock($target->up(), VanillaBlocks::BIG_DRIPLEAF_HEAD(), false);
		}
		$block = VanillaBlocks::{$name}();
		if ($mode === "mature" && $block instanceof Ageable) {
			$block->setAge($block->getMaxAge());
		}
		if ($mode === "rooted" && $name === "DIRT") {
			$block->setDirtType(DirtType::ROOTED());
			$world->setBlock($target->down(), VanillaBlocks::AIR(), false);
		}
		if ($block instanceof GlowLichen) {
			$block->setFaces([Facing::DOWN]);
		}
		$world->setBlock($target, $block, false);
		if ($name === "SMALL_DRIPLEAF" || $block instanceof DoublePlant) {
			$world->setBlock($target->up(), (clone $block)->setTop(true), false);
		}
		if ($mode === "blocked") {
			$world->setBlock($target->up(), VanillaBlocks::STONE(), false);
		} elseif ($mode === "water") {
			$world->setBlock($target->up(), VanillaBlocks::WATER(), false);
			$world->setBlock($target->add(1, 1, 0), VanillaBlocks::WATER(), false);
			$world->setBlock($target->add(-1, 1, 0), VanillaBlocks::WATER(), false);
		} elseif ($mode === "nylium") {
			$world->setBlock($target->add(1, 0, 0), VanillaBlocks::CRIMSON_NYLIUM(), false);
		}
		$player->teleport($target->add(0.5, 0, 2.5), 180, 30);
		$player->getInventory()->setItem(0, VanillaItems::BONE_MEAL()->setCount(64));
		$player->getInventory()->setHeldItemIndex(0);
		$sender->sendMessage("Prepared " . $name . " " . $mode);
		return true;
	}

	public function onInteract(PlayerInteractEvent $event) : void {
		$this->getLogger()->info("INTERACT " . $event->getBlock()->getName() . " " . $event->getItem()->getName());
	}

	public function onGrow(BlockGrowEvent $event) : void {
		$this->getLogger()->info("GROW " . $event->getBlock()->getName());
	}

	public function onStructure(StructureGrowEvent $event) : void {
		$this->getLogger()->info("STRUCTURE " . $event->getBlock()->getName());
	}
}
