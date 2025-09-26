<?php
namespace Alddesign\EzMvc\App;

use Alddesign\EzMvc\App\Orm\OrmObject;
use Alddesign\EzMvc\App\Orm\OrmSettings;
use Alddesign\EzMvc\System\Model;
use DateInterval;
use DateTime;
use DateTimeZone;

class Job extends OrmObject
{
    public ?int $id = 0;
    public string $name = '';
    public string $url = '';
    public int $type = 0;
    public bool $noti = false;
    public string $notiEmail = '';
    public int $notiRespType = 0;
    public int $notiFilterType = 0;
    public string $notiFilter = '';
    public bool $post = false;
    public array $postData = [];
    public int $execIvMinutes = -1;
    public int $execIvHours = -1;
    public int $execMinute = -1;
    public int $execHour = -1;
    public int $execWeekday = -1;
    public int $execDayOfMonth = 0;
    public int $execNext = 0;
    public string $execNextUtc = '';
    public string $execNextLoc = '';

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
        $ormSettings = new OrmSettings(Model::getPdo(), 'jobs', $columns, ['id']);
        $ormSettings->autoIncrement = true;
        return $ormSettings;
    }

    public function ormEvents()
    {
        $this->ormOnLoadProperty(function($name, $value, $rec)
        {
            if($name === 'postData')
                $value = $value ? json_decode($value, true) : [];
                
            return $value;
        });

        $this->ormOnSaveProperty(function($name, $value)
        {
            if($name === 'postData')
                $value = empty($value) ? '' : json_encode($value);

            return $value;
        });
    }

    public function updateExecNext()
    {
        $n = new DateTime('now', new DateTimeZone(EZ_DEFAULT_TIMEZONE));
        $nn = clone $n;
        $t = $n->getTimestamp();

        if($this->execNext <= 0)
            $this->execNext = $t;

        if($this->execNext <= $t)
        {
            switch($this->type)
            {
                case 1: $this->execNext = $t + ($this->execIvMinutes * 60); break;
                case 2: $this->execNext = $t + ($this->execIvHours * 3600); break;
                case 3:
                {
                    $nn->setTime((int)$nn->format('G'), $this->execMinute, 0);
                    if($nn->getTimestamp() < $t)
                        $nn->add(new DateInterval('PT1H')); //Add an hour
                    $this->execNext = $nn->getTimestamp();
                }   
            }
        }

        $utc = new DateTime('@' . $this->execNext);
        $this->execNextUtc = $utc->format('Y-m-d H:i:s');

        $loc = new DateTime('@' . $this->execNext);
        $loc->setTimezone(new DateTimeZone(EZ_DEFAULT_TIMEZONE));
        $this->execNextLoc = $loc->format('Y-m-d H:i:s');
    }

    public function dataFromPostRequest()
    {
        $this->id = intval($_POST['id'] ?? 0);
        $this->name = $_POST['name'] ?? '';
        $this->url = $_POST['url'] ?? '';
        $this->type = intval($_POST['type'] ?? 0);
        $this->noti = boolval($_POST['noti'] ?? false);
        if($this->noti)
        {
            $this->notiEmail = $_POST['notiEmail'] ?? '';
            $this->notiRespType = intval($_POST['notiRespType'] ?? 0);
            $this->notiFilterType = intval($_POST['notiFilterType'] ?? 0);
            $this->notiFilter = $_POST['notiFilter'] ?? '';
        }
        $this->post = boolval($_POST['post'] ?? false);
        if($this->post)
        {
            $this->postData =  ($_POST['postData'] ?? '') ? json_decode($_POST['postData'], true) : '';
        }
        $this->execIvMinutes = intval($_POST['execIvMinutes'] ?? -1);
        $this->execIvHours = intval($_POST['execIvHours'] ?? -1);
        $this->execMinute = intval($_POST['execMinute'] ?? -1);
        $this->execHour = intval($_POST['execHour'] ?? -1);
        $this->execWeekday = intval($_POST['execWeekday'] ?? 0);
        $this->execDayOfMonth = intval($_POST['execDayOfMonth'] ?? 0);
    }

    public function getTypeName()
    {
        return self::TYPES[$this->type];
    }

    public function getIntervalText()
    {
        $execMinute = str_pad($this->execMinute, 2, '0', STR_PAD_LEFT);
        $execHour = str_pad($this->execHour, 2, '0', STR_PAD_LEFT);
        $execWeekday = self::DAYS[$this->execWeekday];
        $execDayOfMonth = str_pad($this->execDayOfMonth, 2, '0', STR_PAD_LEFT);

        return match ($this->type) 
        {
            1 => sprintf('Every %s minute(s)', $this->execIvMinutes),
            2 => sprintf('Every %s hour(s)', $this->execIvHours),
            3 => sprintf('At XX:%s', $execMinute),
            4 => sprintf('Daily at %s:%s', $execHour, $execMinute),
            5 => sprintf('Every %s at %s:%s', $execWeekday, $execHour, $execMinute),
            5 => sprintf('On %s. of month, at %s:%s', $execDayOfMonth, $execHour, $execMinute),
            default => ''
        };
    }
}