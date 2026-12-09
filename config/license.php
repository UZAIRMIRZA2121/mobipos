<?php

return [

    /*
    | When true, every page asks for a valid machine-locked license key first
    | (see App\Support\License). It is off for the online/server deployment.
    | The offline build script (tools/build-offline.ps1) hard-codes this to true
    | in the copy it ships, so it cannot be switched off from the .env file.
    */
    'enforce' => (bool) env('LICENSE_ENFORCE', false),

];
