<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects;

use NhanAZ\BoneMealEffects\Behavior\Block\DirtBlock;
use NhanAZ\BoneMealEffects\Behavior\Block\GrassBlock;
use NhanAZ\BoneMealEffects\Behavior\Block\InWater;
use NhanAZ\BoneMealEffects\Behavior\Plant\Bamboo;
use NhanAZ\BoneMealEffects\Behavior\Plant\CaveVines;
use NhanAZ\BoneMealEffects\Behavior\Plant\General;
use NhanAZ\BoneMealEffects\Behavior\Plant\NativeVegetation;
use NhanAZ\BoneMealEffects\Behavior\Plant\Sapling;
use NhanAZ\BoneMealEffects\Behavior\Plant\SmallFlowers;
use NhanAZ\BoneMealEffects\Behavior\Plant\TallFlowers;
use NhanAZ\BoneMealEffects\Particle\BoneMealEffectParticle;
use pocketmine\block\Block;
use pocketmine\block\BlockTypeIds;
use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\item\VanillaItems;
use pocketmine\plugin\PluginBase;

class Main extends PluginBase {

	protected function onEnable() : void {
		$this->registerEvents();
	}

	public static function onGrow(Block $block) : void {
		$blockPos = $block->getPosition();
		$world = $blockPos->getWorld();
		$world->addParticle($blockPos, new BoneMealEffectParticle());
	}

	public static function isUseBoneMeal(PlayerInteractEvent $event) : bool {
		return !$event->isCancelled() && $event->useBlock() &&
			$event->getAction() === PlayerInteractEvent::RIGHT_CLICK_BLOCK &&
			$event->getItem()->equals(VanillaItems::BONE_MEAL());
	}

	public static function isInWater(Block $block) : bool {
		$blockPos = $block->getPosition();
		$world = $blockPos->getWorld();
		foreach ($blockPos->sides() as $vector3) {
			if ($world->getBlock($vector3)->getTypeId() === BlockTypeIds::WATER) {
				return true;
			}
		}
		return false;
	}

	/**
	 * @return array<int, int>
	 */
	public static function aquaticPlantsTypeIds() : array {
		return [
			BlockTypeIds::CORAL,
			BlockTypeIds::CORAL_FAN,
			BlockTypeIds::SEA_PICKLE,
			BlockTypeIds::WATER # [Exception]
			# TODO: Kelp
		];
	}

	private function registerEvent(Listener $event) : void {
		$this->getServer()->getPluginManager()->registerEvents($event, $this);
	}

	private function registerEvents() : void {
		$this->registerEvent(new Bamboo());
		$this->registerEvent(new CaveVines());
		$this->registerEvent(new DirtBlock());
		$this->registerEvent(new General());
		$this->registerEvent(new GrassBlock());
		$this->registerEvent(new InWater());
		$this->registerEvent(new NativeVegetation());
		$this->registerEvent(new Sapling());
		$this->registerEvent(new SmallFlowers());
		$this->registerEvent(new TallFlowers());
		# TODO: Kelp
		# TODO: Mangrove Leaves
		# TODO: Mangrove Propagule
		# TODO: Mangrove Propagule
		# TODO: Moss Block
		# TODO: Seagrass
	}
}
