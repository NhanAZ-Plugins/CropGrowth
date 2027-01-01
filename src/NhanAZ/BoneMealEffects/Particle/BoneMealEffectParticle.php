<?php

declare(strict_types=1);

namespace NhanAZ\BoneMealEffects\Particle;

use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\LevelEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelEvent;
use pocketmine\world\particle\Particle;

class BoneMealEffectParticle implements Particle {

	public function encode(Vector3 $vector3) : array {
		return [LevelEventPacket::create(
			eventId: LevelEvent::BONE_MEAL_USE,
			eventData: 0,
			position: $vector3
		)];
	}
}
