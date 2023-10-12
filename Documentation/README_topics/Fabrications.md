------------------------------------------------------------
Fabrications
------------------------------------------------------------

###### DV: @version 3.3.1_845_bf0e3b7_2023-05-18_11:52:51

### Version: @tag 2.0.0.A
<br>

#### FABRICATIONS

This document contains information on how to create, configure and execute fabrications.
Fabrications allows you to create dummy data on your localhost because you must ***not use production data on you localhost***.
When you execute a given fabrication file, it will insert dummy data into respective table. You must make fabrication files in certain order keeping foreign keys in mind.

Guidelines:
- Based on the foreign key constraints, decide the order in which your tables should be filled
- Create fabricators(or fabrication files) in the decided order
- Implement 'fake' and 'run' method in fabricators
  - You need to refer fakerphp to implement 'fake'
- Execute fabricators to insert dummy data
<br><br>

#### How to run fabrication files

- Once you are in project's root folder, execute `php spark fabricate`
  - This command finds all the fabrication files in `app/Database/Fabrications` and executes them based on their timestamp order
    <br><br>

#### Where to find fabrication files

- Fabrication files can be found in `app/Database/Fabrications`
  - If there are no files, then you will have to create them
- Note that fabrication files have timestamp in front of them, it defines the order in which they should execute

#### How to create a fabrication file

- You must make fabrication files in certain order keeping foreign key references in mind.
- Once you are in project's root folder, execute `php spark make:fabrication`
- You will be asked to name the fabricator or go with the default name
  - If you choose to name by yourself, suffix 'Fabricator' will be added to that (Users will become UsersFabricator)
  - If you go with the default, you will be asked to choose the model and the default name will be the name of the selected model followed by 'Fabricator'
- You will be asked to select a model from a provided list
  - Note that, every fabricator extends one of the existing model in `app/Models`
  - Choose the model associated with the database-table you want the data to get inserted in
- You can find the newly created file in `app/Database/Fabrications`
  - Note that fabrication file has timestamp in front of them, it defines the order in which they should execute

#### How to configure a fabrication file

- In the fabrication file, you will find 3 important methods
  - run : Inserts dummy data into the respective table.
  - fake : Creates a single row of dummy data
  - pre_fabrication_processing : Fetches foreign keys, custom data generation if required (example : restaurant names), etc.
- You may not need to modify the run method further as its only purpose is to call `fake()` and insert that record into the table
  - You can change the number of records to insert by setting `$numberOfRecordsToGenerate` 
- You must implement `fake()` as it is empty by default
  - This method returns an array of pairs(columnName => value)
  - We are utilising faker to create dummy values ([Codeigniter4 - Generating fake data](https://codeigniter4.github.io/userguide/testing/fabricator.html))
  - There are cases such as foreign keys where we can not randomly generate fake/dummy data (see example below)
    - ```
  
      public function pre_fabrication_processing() {
            // Foreign Keys
        
            $unitsModel = new Units();
            $this->unitIds = $unitsModel->findColumn('id');
  
            $announcementsTypesModel = new AnnouncementTypes();
            $this->typesIds = $announcementsTypesModel->findColumn('id');
      
            $this->restaurants = array('restaurant1', 'restaurant2')

            return;
        }
  
  
      public function fake(&$faker): array 
      {
        
            return [
                'restaurant' => $faker->randomElement($this->restaurants),
                'start' => date('Y-m-d', $faker->dateTimeBetween('now', '+5 days', null)->getTimestamp()),
                'end' => $faker->date(),
                'unit_id' => $faker->randomElement($this->unitIds),
                'announcement_type_id' => $faker->randomElement($this->typesIds),
                'created_by' => $faker->word(),
            ];
        }
      ```
- You may want to implement `pre_fabrication_processing()`
  - For better code quality, keep data preprocessing in this function
  - Examples could be fetching foreign keys, create custom data items, performing operations on data
  
[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Shantanu Deore]: <shantanud@vt.edu>