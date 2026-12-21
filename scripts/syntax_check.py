import glob, os, subprocess

ROOT = r'D:\source\jschedule/src'
errors = []
checked = 0
for dirname in ['com_jschedule', 'lib_untisimport']:
    for fp in glob.glob(os.path.join(ROOT, dirname, '**', '*.php'), recursive=True):
        if os.path.getsize(fp) == 0:
            continue
        r = subprocess.run(['php', '-l', fp], capture_output=True, text=True)
        checked += 1
        if r.returncode != 0:
            errors.append((fp, r.stdout, r.stderr))
print(f'checked {checked} files')
if errors:
    for fp, so, se in errors:
        print('ERROR:', fp)
        print(se or so)
else:
    print('All files pass syntax check')
