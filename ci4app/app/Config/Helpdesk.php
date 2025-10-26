<?php
/**
 * @package EvolutionScript
 * @author: EvolutionScript S.A.C.
 * @Copyright (c) 2010 - 2020, EvolutionScript.com
 * @link http://www.evolutionscript.com
 */

namespace Config;


use CodeIgniter\Config\BaseConfig;

class Helpdesk extends BaseConfig
{
    #Database host
    public string $DB_HOST = 'localhost';

    #Database username
    public string $DB_USER = 'root';

    #Database password
    public string $DB_PASSWORD = '';

    #Database name
    public string $DB_NAME = 'helpdeskz';

    #Database table prefix
    public string $DB_PREFIX = 'hdz_';

    #Database port, do not change it if you are not sure
    public int $DB_PORT = 3306;

    #URL of your helpdesk
    public string $SITE_URL = 'http://mysite.com/support';

    #Upload path for images used in HTML editor and logo
    public string $UPLOAD_PATH = FCPATH.'upload';

    #Default helpdesk language
    public string $DEFAULT_LANG = 'en';

    #URI name to access to staff panel. Ex: staff / then you can access in http://helpdesk.com/staff
    public string $STAFF_URI = 'staff';
}
