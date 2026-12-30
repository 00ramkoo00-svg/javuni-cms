<?php
class Cat extends Eloquent  {
	public function posts() {
		return $this->belongsToMany('Post');	
	}

}