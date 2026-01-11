<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/DbFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.Database
 */
class Reminder {
	private $_reminder;
	private $_reminderTime;
	/**
	 * @AssociationType CRS.Database.DbFacade
	 */
	public $_aReminder;

	/**
	 * @access public
	 */
	public function getReminder() {
		return $this->_reminder;
	}

	/**
	 * @access public
	 * @param aReminder
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setReminder($aReminder) {
		$this->_reminder = $aReminder;
	}

	/**
	 * @access public
	 */
	public function getReminderTime() {
		return $this->_reminderTime;
	}

	/**
	 * @access public
	 * @param aReminderTime
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setReminderTime($aReminderTime) {
		$this->_reminderTime = $aReminderTime;
	}
}
?>