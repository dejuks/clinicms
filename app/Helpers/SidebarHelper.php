<?php

use Illuminate\Support\Facades\Auth;

function getRoleName()
{
    return Auth::user()->role->name ?? null;
}
