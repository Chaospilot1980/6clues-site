from PIL import Image, ImageDraw, ImageFont
import glob
fp=[f for f in glob.glob('/home/claude/6clues-site/assets/fonts/*') if 'ourier' in f or 'Mono' in f]
F=lambda s: ImageFont.truetype(fp[0] if fp else '/usr/share/fonts/truetype/dejavu/DejaVuSansMono.ttf', s)
W,H=1200,960; im=Image.new('RGB',(W,H),(250,247,238)); d=ImageDraw.Draw(im)
ink=(35,35,35); red=(180,40,30); blue=(70,120,180)
def hull(y,h,label):
    d.text((30,y-34),label,font=F(20),fill=ink)
    x0,x1=30,1170
    d.line([(x0,y),(x1-60,y)],fill=ink,width=3); d.line([(x0,y+h),(x1-60,y+h)],fill=ink,width=3)
    d.line([(x0,y),(x0,y+h)],fill=ink,width=3)
    d.line([(x1-60,y),(x1,y+h/2),(x1-60,y+h)],fill=ink,width=3)
    d.text((x0+6,y+h+6),'<- STERN (aft)',font=F(13),fill=(110,110,110)); d.text((x1-150,y+h+6),'BOW (fwd) ->',font=F(13),fill=(110,110,110))
def room(x0,y0,x1,y1,title,sub=()):
    d.rectangle([x0,y0,x1,y1],outline=ink,width=2); d.text((x0+12,y0+10),title,font=F(17),fill=ink)
    for i,s in enumerate(sub): d.text((x0+12,y0+34+i*21),s,font=F(14),fill=ink)
# deck 9
y=60;h=230; hull(y,h,'DECK 9')
room(30,y,250,y+h,'STERN DECK',('open deck · smoking','shelter + ashtray','AP-9-AFT','CAM-9-AFT'))
d.rectangle([248,y+95,256,y+140],fill=red); d.text((262,y+100),'D9-AFT',font=F(13),fill=red)
room(250,y,330,y+h,'AFT',('stairs','down: deck 8'))
room(330,y,700,y+h,'CABINS 9101–9140',('9112 Bergström','9114 suite Ekberg','9116 Wahl · 9118 M. Ekberg','9120 Henning','AP-9-CAB'))
room(700,y,900,y+h,'PROMENADE',('indoor, windows','AP-9-MID'))
room(900,y,1110,y+h,'SKY LOUNGE',('bow windows','AP-9-FWD'))
d.rectangle([1104,y+150,1112,y+195],fill=red); d.text((960,y+200),'D9-FWD (bow deck)',font=F(13),fill=red)
# deck 8
y=380; hull(y,h,'DECK 8')
room(30,y,330,y+h,'POLARIS BAR',('table 14 = corner booth','by the aft stairs (up)','AP-8-BAR'))
d.rectangle([250,y+10,322,y+60],outline=blue,width=3); d.text((256,y+64),'t.14',font=F(13),fill=blue)
room(330,y,520,y+h,'CASINO',('AP-8-CASINO',))
room(520,y,700,y+h,'SEA LOUNGE',('AP-8-MID',))
room(700,y,880,y+h,'EXPLORER',('restaurant',))
room(880,y,1110,y+h,'CABINS 8001–8040',('8022 Lind','8031 Moe','AP-8-FWD'))
# deck 7
y=700; hull(y,h-30,'DECK 7')
room(30,y,330,y+200,'CAR DECK ACCESS',('crew only',))
room(330,y,600,y+200,'SEA STORE',('shop',))
room(600,y,880,y+200,'RECEPTION · ATM',('ATM + CAM-7-ATM','reception 24 h','AP-7-MID'))
room(880,y,1110,y+200,'CONFERENCE',())
d.text((30,H-26),'Red = deck door card readers (re-entry logged at night). Stern deck to Polaris Bar: one flight of stairs.',font=F(13),fill=(90,90,90))
im.save('/home/claude/6clues-site/assets/img/casefiles/the-night-crossing/deckplan.png',optimize=True)
