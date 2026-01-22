<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/UserInterface/UIFacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/Dbfacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/Student.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/Courses.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/Profecrss.php');

/**
 * @access public
 * @author pc
 * @package CRS.AppLogic
 */
class AiF_acade {
	/**
	 * @AssociationType CRS.UserInterface.UIFacade
	 */
	public $_an_AIF_acade;
	/**
	 * @AssociationType CRS.Database.Dbfacade
	 * @AssociationKind Aggregation
	 */
	public $_aDbF_acade;
	/**
	 * @AssociationType CRS.AppLogic.Student
	 * @AssociationKind Aggregation
	 */
	public $_aStudent;
	/**
	 * @AssociationType CRS.AppLogic.Courses
	 * @AssociationKind Aggregation
	 */
	public $_aCourses;
	/**
	 * @AssociationType CRS.AppLogic.Profecrss
	 * @AssociationKind Aggregation
	 */
	public $_aProfecrs;
}


?>