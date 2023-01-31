<?php

function humanify($date)
{
    return $date ? $date->diffForHumans() : 'none';
}
