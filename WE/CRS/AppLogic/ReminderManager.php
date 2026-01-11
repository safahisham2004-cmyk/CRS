<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AlFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.AppLogic
 */
class ReminderManager {
	private $_reminderList;
	/**
	 * @AssociationType CRS.AppLogic.AlFacade
	 */
	public $_aReminder_Manager;
}
/**
     * Create Reminder
     */
    public function createReminder($eventTitle, $reminderTime) {

        if (!is_array($this->_reminderList)) {
            $this->_reminderList = array();
        }

        $reminder = array(
            "eventTitle" => $eventTitle,
            "reminderTime" => $reminderTime
        );

        $this->_reminderList[] = $reminder;

        return "Reminder created successfully";
    }

    /**
     * Receive Reminder
     */
    public function receiveReminder() {

        if (is_array($this->_reminderList) && count($this->_reminderList) > 0) {
            return $this->_reminderList;
        }

        return "No reminders available";
    }
?>