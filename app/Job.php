<?php
namespace Alddesign\EzMvc\App;

use Alddesign\EzMvc\App\Orm\OrmObject;
use Alddesign\EzMvc\App\Orm\OrmSettings;
use Alddesign\EzMvc\System\Model;

class Job extends OrmObject
{
    public int $id = 0;
    public string $name = '';
    public int $type = 1;
    public bool $post = false;
    public string $postData = '';
    public int $execInterval = 0;
    public int $execMinute = 0;
    public int $execHour = 0;
    public int $execWeekday = 0;
    public int $execDayOfMonth = 0;
    public int $execNext = 0;
    public string $execNextStr = '';
    public bool $not = false;
    public string $notEmail = '';
    public int $notResponse = 0;
    public int $notFilter = 0;
    public string $notFilterText = '';

    private const TYPES = 
    [
        1 => 'Minutely',
        2 => 'Hourly',
        3 => 'Hourly at',
        4 => 'Daily at',
        5 => 'Weekly on',
        6 => 'Monthly on',
    ];

    private const DAYS = 
    [
        0 => 'Sun',
        1 => 'Mon',
        2 => 'Tue',
        3 => 'Wed',
        4 => 'Thu',
        5 => 'Fri',
        6 => 'Sat',
    ];

    public function __construct()
    {
        
    }
    
    public static function ormSettings() : OrmSettings
    {
        $columns = array_keys(get_class_vars(self::class));
        return new OrmSettings(Model::getPdo(), 'jobs', $columns, ['id']);
    }

    public function ormEvents()
    {

    }

    public function getTypeName()
    {
        return self::TYPES[$this->type];
    }

    public function getIntervalText()
    {
        $minutes = round($this->execInterval / 60, 0);
        $hours = round($this->execInterval / 3600, 0);
        $execMinute = str_pad($this->execMinute, 2, '0', STR_PAD_LEFT);
        $execHour = str_pad($this->execHour, 2, '0', STR_PAD_LEFT);
        $execWeekday = self::DAYS[$this->execWeekday];
        $execDayOfMonth = str_pad($this->execDayOfMonth, 2, '0', STR_PAD_LEFT);

        return match ($this->type) 
        {
            1 => sprintf('Every %s minute(s)', $minutes),
            2 => sprintf('Every %s hour(s)', $hours),
            3 => sprintf('At XX:%s', $execMinute),
            4 => sprintf('Daily at %s:%s', $execHour, $execMinute),
            5 => sprintf('Every %s at %s:%s', $execWeekday, $execHour, $execMinute),
            5 => sprintf('On %s. of month, at %s:%s', $execDayOfMonth, $execHour, $execMinute),
            default => ''
        };
    }
}