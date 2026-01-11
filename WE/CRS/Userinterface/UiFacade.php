<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AlFacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/DbFacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/Register_Screen.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/LoginScreen.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/Reminder_Screen_.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/Event_Manager.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/ScheduleScreen.php');

/**
 * @access public
 * @author msi
 * @package CRS.Userinterface
 */
class UiFacade {
	/**
	 * @AssociationType CRS.AppLogic.AlFacade
	 */
	public $_an_AlFacade;
	/**
	 * @AssociationType CRS.Database.DbFacade
	 */
	public $_dbFacade;
	/**
	 * @AssociationType CRS.Userinterface.Register Screen
	 * @AssociationKind Aggregation
	 */
	public $_an_Register_Screen;
	/**
	 * @AssociationType CRS.Userinterface.LoginScreen
	 * @AssociationKind Aggregation
	 */
	public $_an_LoginScreen;
	/**
	 * @AssociationType CRS.Userinterface.Reminder Screen 
	 * @AssociationKind Aggregation
	 */
	public $_an_Reminder_Screen;
	/**
	 * @AssociationType CRS.Userinterface.Event Manager
	 * @AssociationKind Aggregation
	 */
	public $_an_Event_Manager;
	/**
	 * @AssociationType CRS.Userinterface.ScheduleScreen
	 * @AssociationKind Aggregation
	 */
	public $_an_Schedule_Screen;
}
/**
     * Constructor
     */
    public function __construct() {
        $this->_an_AlFacade = new AlFacade();
        $this->_dbFacade = new DbFacade();
    }

    /**
     * Use Case: Register
     */
    public function registerUser($username, $password) {
        return $this->_an_AlFacade->registerUser($username, $password);
    }

    /**
     * Use Case: Login
     */
    public function loginUser($username, $password) {
        return $this->_an_AlFacade->loginUser($username, $password);
    }
?>