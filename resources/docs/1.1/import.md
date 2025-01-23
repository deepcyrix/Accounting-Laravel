# Importing and Exporting Files

---

- [Exporting](#exporting)
- [Importing](#importing)
- [Changelog](#changelog)

> {info} All the files that will exported are XLSX format and the required format for importing files is also XLSX format


<a name="exporting"></a>
## Exporting
<!-- ![image](https://freeagent-res.cloudinary.com/image/upload/c_limit,w_1000/dpr_auto,f_auto/website-images/netlify/blog__export-data__export-data-og.gif) -->

In every module there is a "Bulk Actions" button that can be found in the upper right corner of the page

## Export Button
1. Click the **"Bulk-Action"** button

2. A selection will appear kindly click the Export as xlsx button

![Export Bulk Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1711445171/Maxima/Import/Screenshot_2024-03-26_at_5.24.26_PM_aebif3.png)

By default the exported file will be the data of the current month for example
Month of `July` it will only export the data that is set date `July 01 - July 31` current year.

3. Upon Clicking the Export as xlsx button a popup will appear, Input the your desired name of the file
then click `Export` Button.

![Export Modal Popup](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1713835365/Maxima/Import/Screenshot_2024-04-23_at_9.20.55_AM_wvzeup.png)

## Process In Background
After Clicking the `Export` Button in the popup the process of the export will happen in the background
so you only need to wait for it to process and `Refresh` the page.

The Process Exported file will be available in the `Notification` Bell icon in the upper right, Click the Notification bell icon and click the Download button to retrieve the Exported Datas.

>{info} **NOTE:** If the Notification shows `Export Failed` kindly repeat the process if this still persist to occur kindly reach out for support.

## Filtered Data
To select a filtered out date or even a much later date click the Filter button to set a date range

1. It can be found in any page click this symbol button in the upper right:

![Export Filter Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1711445415/Maxima/Import/Screenshot_2024-03-26_at_5.29.36_PM_asb3tt.png)
<!-- {{ asset('aseets/filter.png') }} not working -->
<!-- ![image](http://solarflow.test/assets/filter.png) -->

2. Select a range of date you want or any condition filter available in the form then click the **"Generate"** button

![Export Filter Form](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1711445462/Maxima/Import/Screenshot_2024-03-26_at_5.30.43_PM_wn85c8.png)

3. The image below shown if this is present, the data that will be exported is according to the range that is `active`.

![Export Filter Active](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1711445938/Maxima/Import/Screenshot_2024-03-26_at_5.38.38_PM_w2dbf2.png)

4. Then repeat the process of **Export Button**

<a name="importing"></a>
## Importing

<!-- ![image](https://cdn.dribbble.com/users/1984782/screenshots/4747921/dribbble3.gif) -->


When importing data into **{{env('APP_NAME')}}**, it's essential to follow specific guidelines to ensure smooth processing. The best practice for this is to export data from the module to understand the required format for the import.  


To proceed with the import process effectively, adhere to the following guidelines:

- **Exporting Data**: Refer to the Exporting section for instructions on how to export data from the module. This will provide you with insights into the required columns and specified format of values for the import.

- **Template Download**: Alternatively, you may download the provided template to get started with the import process. The template serves as a reference for the required data format and column specifications.

By following these guidelines and utilizing the provided resources, you can ensure accurate and efficient data importation into  **{{env('APP_NAME')}}**.

## Important Headups
- The code column is important to this feature when there is a matching code that is existing to the system it will **automatically update the entry**, if there is no matching code it will create a new entry so best option here is: 
    - Leave the **code** blank if you want to have new entry in **{{env('APP_NAME')}}**
    - Match the code in the system if you want to update the entry in the **{{env('APP_NAME')}}**

    ## Example
    In the system it has code **230607000001** and name **"John Doe"** then in the excel file xlsx it has an entry that has a code same to the system 230607000001 but name is "John" upon import it will update the entry in the system and will become "John Doe".

<!-- ## Best Practice
- After importing data, it is recommended to export the data again to ensure everything is in the correct format and to verify that the import was successful. -->

## Importing Data
- Steps to Import data:
    1. Go to module that is available in this feature:
        - Bank Transaction
        - Customer (Masterlist)
        - Vendor (Masterlist)

    2. Click the **Import** Button.

        ![Import Button](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1711446924/Maxima/Import/Screenshot_2024-03-26_at_5.51.33_PM_zrsody.png)

    3. Upon clicking the **Import** Button a modal will show kindly follow the guidelines provided and most importantly `Download`
    first the `Template` provided for the import of the module.

        ![Import Download Template](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1711446697/Maxima/Import/Screenshot_2024-03-26_at_5.50.48_PM_ywooyy.png)

    4. The `Template` will contain two sheets, first is the `Worksheet` in this sheet you will input the data that are going to
    be imported to the module, second is the `Guideline` here it contains the instruction for each column.

        ![Import Template Excel](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1711446926/Maxima/Import/Screenshot_2024-03-26_at_5.55.00_PM_gq438j.png)

        >{info} Remove any sample data in the `Worksheet`, ensuring that only the `first sheet` contains relevant information. Please note that only the data from the `first sheet` will be read or imported by the system. Ensure that any additional sheets are either removed or contain no critical data for proper processing.

    5. After Filling the template choose the xlsx file you want to import and click the `import` button.

        ![Import File](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1711447977/Maxima/Import/Screenshot_2024-03-26_at_6.12.00_PM_xlust7.png)

>{warning} Upon importing the file again if it doesn't have a matching **code** chances of duplication will happen.


## Process in Background
Similar to `Export` after clicking the `Import` button the process of importation will happen in the background so you may still continue on working on other task.

`Refresh` the page as the result of the importation process will show in the Notification Bell icon in the upper right, the result will consist of numbers of Rows **Successfully** imported, **Skipped** and **Failed** Rows imported.

If there is a **Failed** rows imported the Notification of this will include a report of why the row has failed to be imported, Click the download button of the report and the downloaded file will be an `XLSX` format file.

upon opening the downloaded report of the failed rows, the report consist of the values of the data you tried to import and then the message error Column reasoning of why they failed and a column of what row are they positioned in the original imported file.

![Import Failed Report](https://res.cloudinary.com/dtrlg0rzc/image/upload/v1713836710/Maxima/Import/Screenshot_2024-04-23_at_9.44.55_AM_lmnbsz.png)

<!-- <a name="changelog"></a>
## Changelog
Version History and Updates:
- Ver 1.0:
    - Sample changes -->
