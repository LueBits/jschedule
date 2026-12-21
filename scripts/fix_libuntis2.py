import os, glob

root = r'D:\source\jschedule/src/lib_untisimport'
for fp in glob.glob(os.path.join(root, '**', '*.php'), recursive=True):
    with open(fp, 'r', encoding='utf-8') as f:
        content = f.read()
    # Remove any @subpackage  untisimport lines
    new_content = content.replace(' * @subpackage  untisimport\n', '')
    # Collapse any double blank lines to single blank line before declare
    new_content = new_content.replace('*/\n\n\ndeclare', '*/\n\ndeclare')
    if new_content != content:
        with open(fp, 'w', encoding='utf-8') as f:
            f.write(new_content)
        print('updated:', os.path.basename(fp))

print("All done")
