import glob, os

root = 'D:\\source\\jschedule\\src\\com_jschedule'
root2 = 'D:\\source\\jschedule\\src\\lib_untisimport'
missing = []
total = 0
for r in [root, root2]:
    for fp in glob.glob(os.path.join(r, '**', '*.php'), recursive=True):
        total += 1
        with open(fp, encoding='utf-8') as f:
            c = f.read()
        if '@package     JSchedule' not in c:
            missing.append(fp)
print(f'total files: {total}')
print(f'missing header: {len(missing)}')
for m in missing:
    print(m)
