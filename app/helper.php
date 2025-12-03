<?php

// Important functions

if(!function_exists('p')){
    function p($date){
        echo"<pre>";
        print_r($date);
        echo"</pre>";
    }
}


if(!function_exists('getAllSessionData')){
    function getAllSessionData(){
        $allSessionData = session()->all();
        return $allSessionData;
    }
}