<?php


class View {


	public function render($_args = []){

		if (is_array($_args) && sizeof($_args) != 0) {
            @extract($_args);
            ob_start();
        }
        
		include VIEW;

	}


}