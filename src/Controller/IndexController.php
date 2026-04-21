<?php

namespace Drupal\database_info\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\database_info\Model\DbModel;
use Drupal\Core\Link;
use Drupal\Core\Url;

use Symfony\Component\HttpFoundation\Response;

/**
 * Defines HelloController class.
 */

class IndexController extends ControllerBase
{

  public function generate_table_report($tablename)
  {


    $db_model   = new DbModel();
    $table  = $db_model->get_table_details($tablename);
    //dd($table);
    $build[] = [
      '#type'   => 'item',
      '#markup' => $this->t('<h1>' . $tablename . '</h1><h2>Total Rows: ' . $table['rows'] . '</h2'),
    ];

    $header = ['Field Name', 'Type', 'Null', 'Key', 'Default'];
    $build[] = [
      '#type'   => 'item',
      '#markup' => $this->t('<h2>Fields</h2>'),
    ];

    $build[] = [
      '#type'   => 'table',
      '#header' => $header,
      '#rows'   => $table['columns'],
      '#empty'  => $this->t('No data available.'),
    ];

    $header = ['Name', 'Column', 'Unique', 'Type'];

    $build[] = [
      '#type'   => 'item',
      '#markup' => $this->t('<h2>Indexes</h2>'),
    ];

    $build[] = [
      '#type'   => 'table',
      '#header' => $header,
      '#rows'   => $table['indexes'],
      '#empty'  => $this->t('No data available.'),
    ];


    return $build;
  }

  public function generate_report()
  {
    $db_model   = new DbModel();
    $db_details = $db_model->get_db_name();
    $tables     = $db_model->get_db_tables();
    //
    //dd($db_details, $tables, $table);



    $header = ['Database', 'Size MB'];


    $build[] = [
      '#type'   => 'item',
      '#markup' => $this->t('Database Name: <strong>@db_name</strong>', [
        '@db_name' => $db_details['database_name'],

      ]),
    ];



    $build[] = [
      '#type'   => 'item',
      '#markup' => $this->t('Size : <strong>@db_size MB</strong>', [
        '@db_size' => $db_details['database_size'],
      ]),
    ];


    $header       = ['Table', 'Rows', 'Size MB', 'View'];
    $tables_links = [];
    foreach ($tables as $table) {
      //$url  = '/admin/database/info/' . ;
      $url            = Url::fromRoute('database_info.table.content', ['tablename' => $table['table']]);
      $link           = Link::fromTextAndUrl($this->t('View Details'), $url)->toRenderable();
      $tables_links[] = [
        $table['table'],
        $table['rows'],
        $table['size'],
        ['data' => $link]
      ];
      //dd($url);
      //$link = Link::fromTextAndUrl($this->t('View Details'), $url)->toRenderable();
    }


    $build[] = [
      '#type'   => 'table',
      '#header' => $header,
      '#rows'   => $tables_links,
      '#empty'  => $this->t('No data available.'),
    ];
    return $build;
  }
}
