#!/bin/bash
# Xuat ban tinh tu http://piecesofqa.local/ vao thu muc $1
set -e
OUT="$1"; [ -n "$OUT" ] || exit 1
wget -q --mirror --convert-links --adjust-extension --page-requisites --no-parent -e robots=off -nH --reject-regex='(\?(s|p|page_id)=|/wp-admin|/wp-json|/wp-login|/feed/|xmlrpc|/comments/)' -P "$OUT" http://piecesofqa.local/ || [ $? = 8 ]
python3 - "$OUT" <<'P'
import os,re,sys
root=sys.argv[1]
for d,_,fs in os.walk(root):
    for f in fs:
        if '?' in f:
            os.replace(os.path.join(d,f),os.path.join(d,f.split('?')[0]))
for d,_,fs in os.walk(root):
    for f in fs:
        if not f.endswith(('.html','.css')): continue
        p=os.path.join(d,f); t=open(p,encoding='utf-8',errors='surrogateescape').read()
        t=re.sub(r'%3F[^"\'\s)>#]*','',t)
        t=re.sub(r'<link[^>]+(wp-json|xmlrpc\.php|/feed/|oembed)[^>]*>\s*','',t)
        t=re.sub(r'<script type="speculationrules">.*?</script>','',t,flags=re.S)
        t=re.sub(r"<link rel=['\"]shortlink['\"][^>]*>\s*",'',t)
        t=t.replace('http://piecesofqa.local','https://paolodinho.github.io/piecesofqa')
        open(p,'w',encoding='utf-8',errors='surrogateescape').write(t)
P
touch "$OUT/.nojekyll"
