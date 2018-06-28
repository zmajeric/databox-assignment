<?php
/**
 * Created by PhpStorm.
 * User: zmajeric
 * Date: 28/06/2018
 * Time: 19:00
 */

Route::group(['middleware' => ['api']], function () {
    Route::get('/main', function (Request $request) {
        return \App\Http\Controllers\MainController::GetServiceData();
    });
    Route::get('/redirect', function (Request $request) {
        return $request->get('code');
    });
});
