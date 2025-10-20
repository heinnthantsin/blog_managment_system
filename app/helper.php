<?php 

if(!function_exists('isActive')){
    function isActive($route){
        return request()->is($route)
            ? 'text-blue-500 font-bold'
            : 'text-gray-700 hover:text-blue-500';
    }
}



