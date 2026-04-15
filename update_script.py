import re
import os

file_path = r'c:\laragon\www\final_project\app\Services\ReportDataService.php'

print(f"Reading file: {file_path}")
if not os.path.exists(file_path):
    print("File not found!")
    exit(1)

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

original_len = len(content)
print(f"Original length: {original_len}")

# 1. Remove summary lines
# We use a pattern that matches the specific Arabic string and the line following it
# We use re.DOTALL to match newlines
summary_pattern = r"\s*'السائقين الحاصلين على رخصة' => \$drivers->filter\(fn\(\$d\) => \$d->driverLicense\)->count\(\),\s*'السائقين بدون رخصة' => \$drivers->filter\(fn\(\$d\) => !\$d->driverLicense\)->count\(\),"

new_content = re.sub(summary_pattern, "", content, flags=re.DOTALL)

if len(new_content) == len(content):
    print("Summary pattern NOT found.")
else:
    print("Summary pattern found and removed.")

content = new_content

# 2. Update columns
columns_pattern = r"'columns' => \['رقم السائق', 'الاسم الكامل', 'الرتبة', 'الرقم العسكري', 'الرقم الوطني', 'الجهة', 'الهاتف', 'رقم الرخصة', 'تاريخ انتهاء الرخصة', 'الحالة'\],"
replacement_columns = "'columns' => ['رقم السائق', 'الاسم الكامل', 'الرتبة', 'الرقم العسكري', 'الرقم الوطني', 'الجهة', 'الهاتف', 'الحالة'],"

new_content = re.sub(columns_pattern, replacement_columns, content)

if len(new_content) == len(content):
    print("Columns pattern NOT found.")
else:
    print("Columns pattern found and replaced.")

content = new_content

# 3. Remove data fields
data_pattern = r"\s*\$driver->driverLicense\?->license_no \?\? 'لا يوجد',\s*\$driver->driverLicense\?->expires_at\?->format\('Y-m-d'\) \?\? 'لا يوجد',"

new_content = re.sub(data_pattern, "", content, flags=re.DOTALL)

if len(new_content) == len(content):
    print("Data pattern NOT found.")
else:
    print("Data pattern found and removed.")

if len(new_content) != original_len:
    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(new_content)
    print("File saved successfully.")
else:
    print("No changes were made to the file.")
