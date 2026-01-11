<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/UiFacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/DbFacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AuthManager.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/EventManager.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/ReminderManager.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/ScheduleManager.php');

/**
 * @access public
 * @author msi
 * @package CRS.AppLogic
 */
class AlFacade {
	/**
	 * @AssociationType CRS.Userinterface.UiFacade
	 */
	public $_an_AlFacade;
	/**
	 * @AssociationType CRS.Database.DbFacade
	 * @AssociationKind Aggregation
	 */
	public $_dbFacade;
	/**
	 * @AssociationType CRS.AppLogic.AuthManager
	 * @AssociationKind Aggregation
	 */
	public $_a_Auth_Manager;
	/**
	 * @AssociationType CRS.AppLogic.EventManager
	 * @AssociationKind Aggregation
	 */
	public $_aEventManager;
	/**
	 * @AssociationType CRS.AppLogic.ReminderManager
	 * @AssociationKind Aggregation
	 */
	public $_aReminder_Manager;
	/**
	 * @AssociationType CRS.AppLogic.ScheduleManager
	 * @AssociationKind Aggregation
	 */
	public $_aScheduleManager;
	/**
     * Constructor
     */
    public function __construct() {
        $this->_a_Auth_Manager = new AuthManager();
    }

    /**
     * Use Case 1: Register
     */
    public function registerUser($username, $password) {
        return $this->_a_Auth_Manager->register($username, $password);
    }

    /**
     * Use Case 2: Login
     */
    public function loginUser($username, $password) {
        return $this->_a_Auth_Manager->login($username, $password);
    }
}
?>