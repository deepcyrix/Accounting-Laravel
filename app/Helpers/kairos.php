<?php

function humanify($date)
{
    return $date ? $date->diffForHumans() : 'no other details..';
}
