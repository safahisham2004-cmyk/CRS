<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/UiFacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/User.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/Reminder.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/Event.php');

/**
 * @access public
 * @author msi
 * @package CRS.Database
 */
class DbFacade {
	/**
	 * @AssociationType CRS.Userinterface.UiFacade
	 */
	public $_dbFacade;
	/**
	 * @AssociationType CRS.Database.User
	 * @AssociationKind Aggregation
	 */
	public $_aUser;
	/**
	 * @AssociationType CRS.Database.Reminder
	 * @AssociationKind Aggregation
	 */
	public $_aReminder;
	/**
	 * @AssociationType CRS.Database.Event
	 * @AssociationKind Aggregation
	 */
	public $_aEvent;
	/**
     * Save User
     */
    public function saveUser($user) {
        $this->_aUser = $user;
        return true;
    }

    /**
     * Get User
     */
    public function getUser() {
        return $this->_aUser;
    }

    /**
     * Save Event
     */
    public function saveEvent($event) {
        $this->_aEvent = $event;
        return true;
    }

    /**
     * Get Event
     */
    public function getEvent() {
        return $this->_aEvent;
    }

    /**
     * Save Reminder
     */
    public function saveReminder($reminder) {
        $this->_aReminder = $reminder;
        return true;
    }

    /**
     * Get Reminder
     */
    public function getReminder() {
        return $this->_aReminder;
    }
}
?>