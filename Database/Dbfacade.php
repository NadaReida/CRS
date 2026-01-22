<?php
require_once(realpath(dirname(__FILE__)) . '/../../CRS/UserInterface/UIFacade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/AppLogic/AiF_acade.php');
require_once(realpath(dirname(__FILE__)) . '/../../CRS/Database/DbConnection.php');

/**
 * @access public
 * @author pc
 * @package CRS.Database
 */
class Dbfacade {
	/**
	 * @AssociationType CRS.UserInterface.UIFacade
	 */
	public $_aDbf_acade;
	/**
	 * @AssociationType CRS.AppLogic.AiF acade
	 */
	public $_aDbF_acade;
	/**
	 * @AssociationType CRS.Database.DbConnection
	 * @AssociationKind Aggregation
	 */
	public $_aDbconnction;
}
?>