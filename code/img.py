import random,sys
from PIL import Image,ImageDraw,ImageFilter
pals=[((196,214,224),(120,146,150),(78,104,92),(44,66,54)),((236,221,205),(196,160,134),(150,112,96),(92,70,64)),((214,226,206),(150,174,138),(100,130,96),(56,82,60)),((228,214,222),(168,140,160),(116,92,116),(66,52,72)),((244,226,190),(214,168,104),(164,112,66),(98,66,44)),((208,218,232),(132,150,180),(88,104,136),(50,60,86))]
for n,p in enumerate(pals):
    random.seed(n+3);W,H=1600,1000
    im=Image.new('RGB',(W,H),p[0]);d=ImageDraw.Draw(im)
    d.ellipse([1100,140,1260,300],fill=(250,244,232))
    for k,base in enumerate((520,660,800)):
        pts=[(0,H)]
        for x in range(0,W+201,200): pts.append((x,base+random.randint(-150,90)))
        pts.append((W,H));d.polygon(pts,fill=p[k+1])
    im.filter(ImageFilter.SMOOTH).save(f'{sys.argv[1]}/anh-mau-{n+1}.jpg',quality=85)
