<?php
declare(strict_types = 1);
namespace Alddesign\EzMvc\App\Controllers;

use Alddesign\EzMvc\App\Job;
use Alddesign\EzMvc\System\Controller;

abstract class Api extends Controller
{
    public static function delete($id)
    {
        /** @var Job $job */
        $job = Job::ormNew([intval($id)]);
        if($job !== false)
        {
            $job->ormDelete();
        }
    }

}