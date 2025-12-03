<?php
return array (
  'id' => 
  array (
    'type' => 'int',
    'params' => '11',
    'null' => 0,
    'autoincrement' => 1,
  ),
  'create_datetime' => 
  array (
    'type' => 'datetime',
    'null' => 0,
  ),
  'creator_contact_id' => 
  array (
    'type' => 'int',
    'params' => '11',
    'null' => 0,
  ),
  'transport' => 
  array (
    'type' => 'enum',
    'params' => '\'EMAIL\',\'SMS\',\'IM\'',
    'null' => 0,
    'default' => 'EMAIL',
  ),
  'direction' => 
  array (
    'type' => 'enum',
    'params' => '\'IN\',\'OUT\'',
    'null' => 0,
  ),
  'contact_id' => 
  array (
    'type' => 'int',
    'params' => '11',
    'null' => 0,
  ),
  'deal_id' => 
  array (
    'type' => 'int',
    'params' => '11',
  ),
  'source_id' => 
  array (
    'type' => 'int',
    'params' => '11',
  ),
  'subject' => 
  array (
    'type' => 'varchar',
    'params' => '255',
  ),
  'body' => 
  array (
    'type' => 'mediumtext',
    'null' => 0,
  ),
  'from' => 
  array (
    'type' => 'varchar',
    'params' => '255',
  ),
  'to' => 
  array (
    'type' => 'varchar',
    'params' => '255',
    'null' => 0,
  ),
  'original' => 
  array (
    'type' => 'tinyint',
    'params' => '4',
    'null' => 0,
    'default' => '0',
  ),
  'event' => 
  array (
    'type' => 'varchar',
    'params' => '64',
  ),
  'conversation_id' => 
  array (
    'type' => 'int',
    'params' => '11',
  ),
);
