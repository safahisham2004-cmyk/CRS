<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/DbFacade.php');

/**
 * @access public
 * @author msi
 * @package CRS.Database
 */
class Event {
	private $_eventld;
	private $_title;
	private $_data;
	private $_description;
	/**
	 * @AssociationType CRS.Database.DbFacade
	 */
	public $_aEvent;

	/**
	 * @access public
	 */
	public function getEventld() {
		return $this->_eventld;
	}

	/**
	 * @access public
	 * @param aEventld
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setEventld($aEventld) {
		$this->_eventld = $aEventld;
	}

	/**
	 * @access public
	 */
	public function getTitle() {
		return $this->_title;
	}

	/**
	 * @access public
	 * @param aTitle
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setTitle($aTitle) {
		$this->_title = $aTitle;
	}

	/**
	 * @access public
	 */
	public function getData() {
		return $this->_data;
	}

	/**
	 * @access public
	 * @param aData
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setData($aData) {
		$this->_data = $aData;
	}

	/**
	 * @access public
	 */
	public function getDescription() {
		return $this->_description;
	}

	/**
	 * @access public
	 * @param aDescription
	 * @return void
	 * 
	 * @ReturnType void
	 */
	public function setDescription($aDescription) {
		$this->_description = $aDescription;
	}
	/**
     * Save Event
     */
    public function saveEvent() {
        // محاكاة حفظ البيانات
        return true;
    }

    /**
     * Update Event
     */
    public function updateEvent($title, $date, $description) {
        $this->_title = $title;
        $this->_data = $date;
        $this->_description = $description;

        return true;
    }

    /**
     * Delete Event
     */
    public function deleteEvent() {
        // محاكاة حذف البيانات
        $this->_eventld = null;
        $this->_title = null;
        $this->_data = null;
        $this->_description = null;

        return true;
    }
}
?>