<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/api/v1/user' => [
            [['_route' => 'app_web_createuser_v1__invoke', '_controller' => 'App\\Controller\\Web\\CreateUser\\v1\\Controller'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'app_web_getuser_v1__invoke', '_controller' => 'App\\Controller\\Web\\GetUser\\v1\\Controller'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/v2/user' => [[['_route' => 'app_web_createuser_v2__invoke', '_controller' => 'App\\Controller\\Web\\CreateUser\\v2\\Controller'], null, ['POST' => 0], null, false, false, null]],
        '/api/v1/get-token' => [[['_route' => 'app_web_gettoken_v1__invoke', '_controller' => 'App\\Controller\\Web\\GetToken\\v1\\Controller'], null, ['POST' => 0], null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\Web\\Login\\v1\\Controller::login'], null, null, null, false, false, null]],
        '/api/v1/create-phone-user' => [[['_route' => 'app_web_phoneuserform_v1_create_manageuser', '_controller' => 'App\\Controller\\Web\\PhoneUserForm\\v1\\CreateController::manageUserAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/api/v1/refresh-token' => [[['_route' => 'app_web_refreshtoken_v1__invoke', '_controller' => 'App\\Controller\\Web\\RefreshToken\\v1\\Controller'], null, ['POST' => 0], null, false, false, null]],
        '/api/v1/get-user-list' => [[['_route' => 'app_web_renderuserlist_v1__invoke', '_controller' => 'App\\Controller\\Web\\RenderUserList\\v1\\Controller'], null, ['GET' => 0], null, false, false, null]],
        '/api/v1/create-user' => [[['_route' => 'app_web_userform_v1_create_manageuser', '_controller' => 'App\\Controller\\Web\\UserForm\\v1\\CreateController::manageUserAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/world/hello' => [[['_route' => 'hello_world', '_controller' => 'App\\Controller\\WorldController::hello'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/api/v1/(?'
                    .'|u(?'
                        .'|ser/(?'
                            .'|(\\d+)(*:69)'
                            .'|([^/]++)(*:84)'
                        .')'
                        .'|pdate\\-(?'
                            .'|phone\\-user/([^/]++)(*:122)'
                            .'|user(?'
                                .'|\\-avatar\\-link/([^/]++)(*:160)'
                                .'|/([^/]++)(*:177)'
                            .')'
                        .')'
                    .')'
                    .'|get\\-user\\-by\\-login/([^/]++)(*:217)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        69 => [[['_route' => 'app_web_deleteuser_v1__invoke', '_controller' => 'App\\Controller\\Web\\DeleteUser\\v1\\Controller'], ['id'], ['DELETE' => 0], null, false, true, null]],
        84 => [[['_route' => 'app_web_updateuserlogin_v1__invoke', '_controller' => 'App\\Controller\\Web\\UpdateUserLogin\\v1\\Controller'], ['id'], ['PATCH' => 0], null, false, true, null]],
        122 => [[['_route' => 'app_web_phoneuserform_v1_edit_manageuser', '_controller' => 'App\\Controller\\Web\\PhoneUserForm\\v1\\EditController::manageUserAction'], ['id'], ['GET' => 0, 'PATCH' => 1], null, false, true, null]],
        160 => [[['_route' => 'app_web_updateuseravatarlink_v1_getuserbylogin', '_controller' => 'App\\Controller\\Web\\UpdateUserAvatarLink\\v1\\Controller::getUserByLoginAction'], ['id'], ['POST' => 0], null, false, true, null]],
        177 => [[['_route' => 'app_web_userform_v1_edit_manageuser', '_controller' => 'App\\Controller\\Web\\UserForm\\v1\\EditController::manageUserAction'], ['id'], ['GET' => 0, 'PATCH' => 1], null, false, true, null]],
        217 => [
            [['_route' => 'app_web_getusersbylogin_v1_getuserbylogin', '_controller' => 'App\\Controller\\Web\\GetUsersByLogin\\v1\\Controller::getUserByLoginAction'], ['login'], ['GET' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
