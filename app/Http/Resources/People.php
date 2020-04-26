<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class People extends JsonResource {
	/**
	 * Transform the resource into an array.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return array
	 */
	public function toArray($request) {
		return [
			'id' => $this->id,
			'name' => $this->name,

			'is_car_owner' => $this->is_car_owner,
			'house_id' => $this->house_id,

		];
	}
}
