import glob, os

root = r'D:\source\jschedule/src/lib_untisimport'
for fp in glob.glob(os.path.join(root, '**', '*.php'), recursive=True):
    with open(fp, encoding='utf-8') as f:
        c = f.read()
    if '@subpackage  untisimport' in c:
        c = c.replace(' * @subpackage  untisimport\n', '')
    # Collapse multiple blank lines after header into single blank line before declare
    c = c.replace('*/\n\n\ndeclare', '*/\n\ndeclare')
    with open(fp, 'w', encoding='utf-8') as f:
        f.write(c)
    print('updated', os.path.basename(fp))
print("done")
