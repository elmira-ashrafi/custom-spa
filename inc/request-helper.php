<?php 

if( ! defined("ABSPATH") ) exit;


class Request_helper {
    public static function is_fragment_request () {
        return !empty($_SERVER["HTTP_X_REQUESTED_WITH"]) && $_SERVER["HTTP_X_REQUESTED_WITH"] === "XMLHttpRequest";
    }
}