# Importing and Exporting Files

---

- [Exporting](#exporting)
- [Importing](#importing)
- [Changelog](#changelog)

> {info} All the files that will exported are XLSX format and the required format for importing files is also XLSX format


<a name="exporting"></a>
## Exporting
![image](https://freeagent-res.cloudinary.com/image/upload/c_limit,w_1000/dpr_auto,f_auto/website-images/netlify/blog__export-data__export-data-og.gif)

in every module there is a "Bulk-Action" button that can be found in the upper right corner of the page

## Export Button
1. Click the **"Bulk-Action"** button

2. A selection will appear kindly click the Export as xlsx button

By default the exported file will be the data of the current month for example
Month of July it will only export the data that is set date is July


## Filtered Data
To select a filtered out date or even a much later date click the Filter button to set a date range

1. it can be found in any page click this symbol button in the upper right:

<!-- {{ asset('aseets/filter.png') }} not working -->
<!-- ![image](http://solarflow.test/assets/filter.png) -->

2. select a range of date you want then click the **"Generate"** button

3. Then repeat the process of **Export Button**

<a name="importing"></a>
## Importing

![image](https://cdn.dribbble.com/users/1984782/screenshots/4747921/dribbble3.gif)

When importing a numureous data to the **{{env('APP_NAME')}}** there are certain guidelines to be followed.
the **best practice** for this is exporting a data in the module to see the format that is set for the import
these requires a certain columns and specified format of the values. See [Exporting](#exporting) section how to export.

## Important Headups
- The code column is important to this feature when there is a matching code that is existing to the system it will **automatically update the entry**, if there is no matching code it will create a new entry so best option here is: 
    - Leave the **code** blank if you want to have new entry in **{{env('APP_NAME')}}**
    - Match the code in the system if you want to update the entry in the **{{env('APP_NAME')}}**

    ## Example
    In the system it has code **230607000001** and name **"John Doe"** then in the excel file xlsx it has an entry that has a code same to the system 230607000001 but name is "John" upon import it will update the entry in the system and will become "John Doe".

## Best Practice
- After importing data, it is recommended to export the data again to ensure everything is in the correct format and to verify that the import was successful.

## Importing Data
- Steps to Import data:
    1. Go to any module
    2. Click the **Import** Button
    3. Choose the xlsx file you want to import

>{warning} Upon importing the file again if it has a new entry chances of duplication will happen


<a name="changelog"></a>
## Changelog
Version History and Updates:
- Ver 1.0:
    - Sample changes
