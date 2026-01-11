<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AlFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.AppLogic
 */
class ScheduleManager {
	private $_schedule;
	/**
	 * @AssociationType CRS.AppLogic.AlFacade
	 */
	public $_aScheduleManager;

	/**
	 * @access public
	 */
	public function getSchedule() {
		return $this->_schedule;
	}

	/**
	 * @access public
	 * @param aSchedule
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setSchedule($aSchedule) {
		$this->_schedule = $aSchedule;
	}
	/**
     * Organize Schedule
     */
    public function organizeSchedule($events) {

        if (!is_array($events)) {
            return "No events to organize";
        }

        // تخزين الجدول (محاكاة)
        $this->_schedule = $events;

        return "Schedule organized successfully";
    }

    /**
     * View Schedule
     */
    public function viewSchedule() {

        if (is_array($this->_schedule) && count($this->_schedule) > 0) {
            return $this->_schedule;
        }

        return "Schedule is empty";
    }
}
?>