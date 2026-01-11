<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/UiFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.Userinterface
 */
class ScheduleScreen {
	/**
	 * @AssociationType CRS.Userinterface.UiFacade
	 */
	public $_an_Schedule_Screen;
}
/**
	 * @var array
	 */
	private $_eventList;

	/**
	 * @access public
	 */
	public function displaySchedule() {
		$this->_eventList = $this->_an_Schedule_Screen->viewSchedule();
		return $this->_eventList;
	}
?>