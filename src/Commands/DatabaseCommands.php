<?php

namespace Drupal\database_info\Commands;

use Drush\Commands\DrushCommands;
use Drupal\database_info\Model\DbModel;
use Drupal\Core\Database\Connection;

/**
 * This command returns some details of the database
 */
class DatabaseCommands extends DrushCommands
{

  /**
   * DB active connection.
   *
   */
  protected $db_model;

  /**
   */
  public function __construct(Connection $database)
  {
    parent::__construct();
    $this->db_model = new DbModel();
  }

  /**
   * Return database name, tables, size, number of rows.
   *
   * @param string $tableName
   * * @command db:info
   * @aliases dbi
   * @usage drush db:info
   * @usage drush db:info users
   */
  public function getDbInfo($tableName = NULL)
  {

    //$db_options = $this->database->getConnectionOptions();
    //$db_name = $db_options['database'];

    if (empty($tableName)) {
      $this->showGeneralInfo();
    } else {
      $this->showTableDetails($tableName);
    }
  }

  /**
   * Show DB details and table list.
   */
  private function showGeneralInfo()
  {

    $db_details       = $this->db_model->get_db_name();
    //dd($db_details);
    $this->output()->writeln("<info>DB Name :</info> {$db_details['database_name']}\n",);
    $this->output()->writeln(sprintf("<info>DB  Size :</info> %.2f MB\n", $db_details['database_size']));



    $table_rows = $this->db_model->get_db_tables();

    $this->io()->title('Table List');
    $this->io()->table(['Table', 'Rows', 'Size (MB)'], $table_rows);
  }

  /**
   * Show fields, indexes and keys
   */
  private function showTableDetails($tableName)
  {
    $this->io()->title("Table: $tableName");
    $table_structure = $this->db_model->get_table_details($tableName);
    //dd($table_structure);
    $this->io()->section('Table Structure');
    //dd($table_structure['columns']);
    $this->io()->table(['Field Name', 'Type', 'Null', 'Key', 'Default'], $table_structure['columns']);
    $this->io()->section('Indexes');
    $this->io()->table(['Name', 'Column', 'Unique', 'Type'], $table_structure['indexes']);
  }
}
