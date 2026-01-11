<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AlFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.AppLogic
 */
class EventManager {
	private $_eventManager;
	/**
	 * @AssociationType CRS.AppLogic.AlFacade
	 */
	public $_aEventManager;

	/**
	 * @access public
	 */
	public function getEventManager() {
		return $this->_eventManager;
	}

	/**
	 * @access public
	 * @param aEventManager
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setEventManager($aEventManager) {
		$this->_eventManager = $aEventManager;
	}
	/**
     * Create Event
     */
    public function createEvent($title, $date, $description) {

        if (!is_array($this->_eventManager)) {
            $this->_eventManager = array();
        }

        $event = array(
            "title" => $title,
            "date" => $date,
            "description" => $description
        );

        $this->_eventManager[] = $event;

        return "Event created successfully";
    }

    /**
     * Edit Event
     */
    public function editEvent($index, $title, $date, $description) {

        if (isset($this->_eventManager[$index])) {
            $this->_eventManager[$index]["title"] = $title;
            $this->_eventManager[$index]["date"] = $date;
            $this->_eventManager[$index]["description"] = $description;

            return "Event updated successfully";
        }

        return "Event not found";
    }

    /**
     * Delete Event
     */
    public function deleteEvent($index) {

        if (isset($this->_eventManager[$index])) {
            unset($this->_eventManager[$index]);
            return "Event deleted successfully";
        }

        return "Event not found";
}
?>