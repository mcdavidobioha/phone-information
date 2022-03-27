<?php

class init
{

    public function __construct($case = false) {

        switch($case) {
            case 'activate' :
                self::activate();
                break;

            case 'deactivate' :
                self::deactivate();
                break;

            default:
                wp_die('Invalid Access');
        }
    }

    public static function on_activate() {
        new init('activate');
    }

    public static function on_deactivate() {
        new init('deactivate');
    }

    private static function activate()
    {
//        global $wpdb;
//
//        add_option('tdih_options', array('date_format' => 'YYYY-MM-DD', 'era_mark' => 1, 'no_events' =>__('No Events', 'this-day-in-history'), 'exclude_search' => 1));
//
//        add_option('tdih_db_version', TDIH_DB_VERSION);
//
//        $role = get_role('administrator');
//
//        if(!$role->has_cap('manage_tdih_events')) { $role->add_cap('manage_tdih_events'); }

    }
    private static function deactivate() {
        // do nowt
    }
}