<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Userinterface/UiFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.Userinterface
 */
class Event_Manager {
	/**
	 * @AssociationType CRS.Userinterface.UiFacade
	 */
	public $_an_Event_Manager;
}
/**
	 * @var string
	 */
	private $_eventTitle;

	/**
	 * @var string
	 */
	private $_eventDate;

	/**
	 * @var string
	 */
	private $_eventDescription;

	/**
	 * @access public
	 */
	public function createEvent($title, $date, $description) {
		$this->_eventTitle = $title;
		$this->_eventDate = $date;
		$this->_eventDescription = $description;

		return $this->_an_Event_Manager->addEvent(
			$this->_eventTitle,
			$this->_eventDate,
			$this->_eventDescription
		);
	}

	/**
	 * @access public
	 */
	public function editEvent($eventId, $title, $date, $description) {
		return $this->_an_Event_Manager->updateEvent(
			$eventId,
			$title,
			$date,
			$description
		);
	}

	/**
	 * @access public
	 */
	public function deleteEvent($eventId) {
		return $this->_an_Event_Manager->removeEvent($eventId);
	}

?>