// KIWI TRAILS 行程規劃：會員行程由 MariaDB 保存，景點由 attractions API 載入。
const $ = id => document.getElementById(id);
const today = new Date();
const dateISO = d => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}`;
const dateText = value => new Date(value+"T00:00:00").toLocaleDateString("zh-TW",{month:"numeric",day:"numeric",weekday:"short"});
const addDays = (value,n) => { const d=new Date(value+"T00:00:00"); d.setDate(d.getDate()+n); return dateISO(d); };
const esc = s => String(s??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
async function api(url,body){const r=await fetch(url,body?{method:"POST",headers:{"Content-Type":"application/json"},credentials:"same-origin",body:JSON.stringify(body)}:{credentials:"same-origin"});const j=await r.json();if(!r.ok||!j.success)throw new Error(j.message||"資料讀取失敗");return j;}
let attractions=[],favoriteAttractions=[],trips=[],currentTripId=null,selectedDayIndex=0,editingTripId=null,selectedFavoriteIds=new Set(),showRoute=false,draggedItemId=null;
let map=null,directionsService=null,directionsRenderer=null,markers=[],mapReady=false,routeRequestId=0;
const currentTrip=()=>trips.find(t=>String(t.id)===String(currentTripId));
const currentDay=()=>currentTrip()?.days[selectedDayIndex];
const findAttraction=id=>attractions.find(a=>Number(a.attraction_id)===Number(id));
function makeTrip(name,start,days,id=null){return{id:id??null,name,startDate:start,days:Array.from({length:days},(_,i)=>({date:addDays(start,i),items:[]}))};}
function normalizeTrips(data){
 const byId=new Map();
 data.trips.forEach(t=>byId.set(Number(t.trip_id),makeTrip(t.trip_name,t.start_date,Number(t.days),Number(t.trip_id))));
 data.items.forEach(row=>{const trip=byId.get(Number(row.trip_id));if(!trip)return;const day=trip.days[Number(row.day_number)-1];if(!day)return;day.items.push({id:String(row.trip_attraction_id),attractionId:Number(row.attraction_id)});});
 trips=[...byId.values()];
}
async function syncTrip(){
 const t=currentTrip();if(!t)return;
 const saved=await api("php/trips.php",{action:"save",trip_id:t.id,trip_name:t.name,start_date:t.startDate,days:t.days.length});
 t.id=Number(saved.trip_id);currentTripId=t.id;
 const items=[];t.days.forEach((d,i)=>d.items.forEach((it,j)=>items.push({day_number:i+1,attraction_id:it.attractionId,sort_order:j})));
 await api("php/trips.php",{action:"items",trip_id:t.id,items});
}
async function reloadData(){
 const [a,t,f]=await Promise.all([api("php/attractions.php"),api("php/trips.php"),api("php/favorites.php")]);
 attractions=a.items.map(x=>({...x,attraction_id:Number(x.attraction_id),latitude:Number(x.latitude),longitude:Number(x.longitude)}));favoriteAttractions=f.items.filter(x=>x.item_type==="attraction"&&x.attraction_id).map(x=>({...x,attraction_id:Number(x.attraction_id),latitude:Number(x.latitude),longitude:Number(x.longitude)}));
 normalizeTrips(t);
 if(!trips.length){
   let legacy=[];try{legacy=JSON.parse(localStorage.getItem("kiwiTrailsTrips")||"[]");}catch{}
   const legacyNames={1:"Skyline Queenstown",2:"Queenstown Gardens",3:"Christchurch Gondola",4:"Shamarra Alpacas",5:"Te Anau Glowworm Caves",6:"Milford Sound",7:"Hobbiton Movie Set",8:"Waitomo Glowworm Caves",9:"Wellington Cable Car",10:"Sky Tower"};
   if(Array.isArray(legacy)&&legacy.length){
     for(const old of legacy){
       const start=old.startDate||dateISO(today),days=Array.isArray(old.days)&&old.days.length?old.days.length:5;
       const trip=makeTrip(old.name||"匯入的舊行程",start,days);
       trip.days.forEach((day,i)=>{const oldDay=old.days?.[i];day.items=(oldDay?.items||[]).map(item=>{const name=legacyNames[Number(item.favoriteId)];const a=attractions.find(x=>x.name===name);return a?{id:crypto.randomUUID(),attractionId:a.attraction_id}:null;}).filter(Boolean);});
       trips.push(trip);currentTripId=null;await syncTrip();
     }
     localStorage.removeItem("kiwiTrailsTrips");
   }else{
     const start=makeTrip("南島探索之旅",dateISO(today),5);trips=[start];currentTripId=null;await syncTrip();
   }
 }
 currentTripId=currentTripId??trips[0]?.id;render();
}
function showMapMessage(message){const box=$("map");if(box)box.innerHTML='<div class="map-message">'+esc(message)+'</div>';}
function loadGoogleMaps(){
 const key=window.GOOGLE_MAPS_API_KEY;
 if(!key||key==="YOUR_GOOGLE_MAPS_API_KEY"){showMapMessage("尚未設定 Google Maps API Key。");return;}
 window.initKiwiGoogleMap=()=>{map=new google.maps.Map($("map"),{center:{lat:-43.8,lng:170.5},zoom:5,mapTypeControl:false,streetViewControl:false,mapTypeId:"roadmap"});directionsService=new google.maps.DirectionsService();directionsRenderer=new google.maps.DirectionsRenderer({map,suppressMarkers:true,polylineOptions:{strokeColor:"#347fd1",strokeWeight:5,strokeOpacity:.88}});mapReady=true;renderMap();};
 const script=document.createElement("script");script.src="https://maps.googleapis.com/maps/api/js?key="+encodeURIComponent(key)+"&callback=initKiwiGoogleMap&language=zh-TW&region=NZ";script.async=true;script.defer=true;script.onerror=()=>showMapMessage("Google Maps 載入失敗，請檢查 API Key。");document.head.appendChild(script);
}
function render(){
 const trip=currentTrip();if(!trip)return;
 selectedDayIndex=Math.min(selectedDayIndex,trip.days.length-1);
 $("tripList").innerHTML=trips.map(t=>`<button class="trip-item ${String(t.id)===String(currentTripId)?"active":""}" data-trip="${t.id}"><span class="trip-symbol">✈</span><span><strong>${esc(t.name)}</strong><small>${t.days.length} 天・${dateText(t.days[0].date)}</small></span></button>`).join("");
 $("currentTripName").textContent=trip.name;$("tripMeta").textContent=dateText(trip.days[0].date)+" 出發　・　"+dateText(trip.days.at(-1).date)+" 結束";$("tripDayCount").textContent=trip.days.length;
 $("dayTabs").innerHTML=trip.days.map((d,i)=>`<button class="day-tab ${i===selectedDayIndex?"active":""}" data-day="${i}"><strong>第 ${String(i+1).padStart(2,"0")} 天</strong><small>${dateText(d.date)}</small></button>`).join("");
 const day=currentDay();$("selectedDayKicker").textContent="DAY "+String(selectedDayIndex+1).padStart(2,"0");$("selectedDateTitle").textContent=dateText(day.date)+" 行程";
 $("attractionList").innerHTML=day.items.map((it,i)=>{const a=findAttraction(it.attractionId);if(!a)return"";return `<article class="attraction-card" draggable="true" data-item="${it.id}"><span class="drag-handle">⠿</span><img class="attraction-thumb" src="${esc(a.image)}" alt=""><div class="attraction-info"><h4>${esc(a.name)}</h4><p>${esc(a.description)}</p><span class="city-chip">⌖ ${esc(a.city)}</span></div><div class="card-actions"><button class="mini-btn" data-move="-1" data-id="${it.id}" ${i===0?"disabled":""}>↑</button><button class="mini-btn" data-move="1" data-id="${it.id}" ${i===day.items.length-1?"disabled":""}>↓</button><button class="mini-btn remove" data-remove="${it.id}">×</button></div></article>`;}).join("");
 $("emptyDay").classList.toggle("hidden",day.items.length>0);$("attractionList").classList.toggle("hidden",!day.items.length);$("mapCount").textContent="目前 "+day.items.length+" 個景點";$("addDayBtn").disabled=trip.days.length>=30;$("removeDayBtn").disabled=trip.days.length<=1;renderMap();
}
function renderMap(){
 if(!mapReady||!map)return;markers.forEach(m=>m.setMap(null));markers=[];if(directionsRenderer)directionsRenderer.set("directions",null);
 const items=currentDay().items.map(x=>findAttraction(x.attractionId)).filter(x=>x&&Number.isFinite(x.latitude)&&Number.isFinite(x.longitude));const bounds=new google.maps.LatLngBounds();
 items.forEach((a,i)=>{const pos={lat:a.latitude,lng:a.longitude};const m=new google.maps.Marker({position:pos,map,title:a.name,label:{text:String(i+1),color:"#fff",fontWeight:"700"}});const info=new google.maps.InfoWindow({content:"<strong>"+esc(a.name)+"</strong><br>"+esc(a.city)});m.addListener("click",()=>info.open({anchor:m,map}));markers.push(m);bounds.extend(pos);});
 if(items.length===1){map.setCenter(bounds.getCenter());map.setZoom(11);}else if(items.length>1)map.fitBounds(bounds,48);else{map.setCenter({lat:-43.8,lng:170.5});map.setZoom(5);}
 $("routeBtn").textContent=showRoute?"✓ 隱藏開車路線":"⌁ 顯示開車路線";$("routeBtn").disabled=items.length<2;$("routeGoogleBtn").disabled=items.length<2;
 if(showRoute&&items.length>1)drawRoute(items);else $("routeDuration").textContent=items.length<2?"至少需要 2 個景點才能規劃路線。":"依照景點順序規劃開車路線";
}
function drawRoute(items){const request=++routeRequestId;const origin={lat:items[0].latitude,lng:items[0].longitude},last=items.at(-1),destination={lat:last.latitude,lng:last.longitude};const waypoints=items.slice(1,-1).map(a=>({location:{lat:a.latitude,lng:a.longitude},stopover:true}));directionsService.route({origin,destination,waypoints,optimizeWaypoints:false,travelMode:google.maps.TravelMode.DRIVING},(result,status)=>{if(request!==routeRequestId||!showRoute)return;if(status==="OK"){directionsRenderer.setDirections(result);const sec=result.routes[0].legs.reduce((s,l)=>s+(l.duration?.value||0),0);$("routeDuration").textContent="開車總移動時間：約 "+Math.round(sec/60)+" 分鐘";}else $("routeDuration").textContent="目前無法取得開車路線。";});}
function openRouteInGoogleMaps(){const list=currentDay().items.map(x=>findAttraction(x.attractionId)).filter(Boolean);if(list.length<2)return;const point=a=>a.latitude+","+a.longitude;const p=new URLSearchParams({api:"1",origin:point(list[0]),destination:point(list.at(-1)),travelmode:"driving"});if(list.length>2)p.set("waypoints",list.slice(1,-1).map(point).join("|"));window.open("https://www.google.com/maps/dir/?"+p.toString(),"_blank","noopener,noreferrer");}
function openTripDialog(edit=false){const t=edit?currentTrip():null;editingTripId=t?.id??null;$("tripDialogTitle").textContent=edit?"編輯行程":"新增行程";$("tripNameInput").value=t?.name||"";$("tripDateInput").value=t?.startDate||dateISO(today);$("tripDaysInput").value=t?.days.length||5;$("tripDialog").showModal();}
async function saveTrip(e){e.preventDefault();const name=$("tripNameInput").value.trim(),start=$("tripDateInput").value,days=Number($("tripDaysInput").value);if(!name||!start||!Number.isInteger(days)||days<1||days>30)return;
 try{if(editingTripId){const t=currentTrip(),old=t.days;t.name=name;t.startDate=start;t.days=Array.from({length:days},(_,i)=>old[i]||({date:addDays(start,i),items:[]}));t.days.forEach((d,i)=>d.date=addDays(start,i));}else{const t=makeTrip(name,start,days);trips.push(t);currentTripId=null;selectedDayIndex=0;}await syncTrip();$("tripDialog").close();render();}catch(err){alert(err.message);}}
function openFavoriteDialog(){selectedFavoriteIds=new Set();$("favoriteSearch").value="";$("favoriteCity").value="";renderFavoriteChoices();$("favoriteDialog").showModal();}
function renderFavoriteChoices(){const existing=new Set(currentDay().items.map(x=>x.attractionId)),q=$("favoriteSearch").value.trim().toLowerCase(),city=$("favoriteCity").value;const list=favoriteAttractions.filter(a=>(!q||(a.name+" "+a.city).toLowerCase().includes(q))&&(!city||a.city===city));$("favoriteChoices").innerHTML=list.map(a=>{const added=existing.has(a.attraction_id),selected=selectedFavoriteIds.has(a.attraction_id);return `<div class="favorite-choice ${selected?"selected":""} ${added?"disabled":""}" data-favorite="${a.attraction_id}"><img src="${esc(a.image)}" alt=""><span><strong>${esc(a.name)}</strong><small>${esc(a.city)} ・ ${esc(a.description)}</small></span>${added?'<em class="already-added">已加入</em>':""}</div>`;}).join("")||'<p class="form-help">目前沒有可加入的景點，請稍後再試。</p>';$("favoriteChoices").querySelectorAll(".favorite-choice:not(.disabled)").forEach(card=>card.addEventListener("click",()=>{const id=Number(card.dataset.favorite);selectedFavoriteIds.has(id)?selectedFavoriteIds.delete(id):selectedFavoriteIds.add(id);card.classList.toggle("selected",selectedFavoriteIds.has(id));}));}
async function saveItems(){try{await syncTrip();}catch(e){alert(e.message);}}
async function addSelectedFavorites(){const day=currentDay();selectedFavoriteIds.forEach(id=>{if(!day.items.some(x=>x.attractionId===id))day.items.push({id:crypto.randomUUID(),attractionId:id});});$("favoriteDialog").close();render();await saveItems();}
async function moveItem(id,dir){const a=currentDay().items,i=a.findIndex(x=>String(x.id)===String(id)),j=i+dir;if(i<0||j<0||j>=a.length)return;[a[i],a[j]]=[a[j],a[i]];render();await saveItems();}
async function removeItem(id){if(!confirm("確定要將這個景點從當日行程移除嗎？"))return;currentDay().items=currentDay().items.filter(x=>String(x.id)!==String(id));render();await saveItems();}
async function reorder(fromId,toId){const a=currentDay().items,from=a.findIndex(x=>String(x.id)===String(fromId)),to=a.findIndex(x=>String(x.id)===String(toId));if(from<0||to<0||from===to)return;const [item]=a.splice(from,1);a.splice(to,0,item);render();await saveItems();}
async function init(){
 try{const session=await api("php/session.php");if(!session.member){showMapMessage("請先登入會員，再建立及讀取雲端行程。");$("tripList").innerHTML='<p class="form-help">登入後即可管理個人行程。</p>';return;}await reloadData();const cities=[...new Set(attractions.map(a=>a.city))].sort();cities.forEach(c=>$("favoriteCity").add(new Option(c,c)));loadGoogleMaps();}
 catch(e){showMapMessage(e.message);$("tripList").innerHTML='<p class="form-help">'+esc(e.message)+'</p>';}
}
$("newTripBtn").addEventListener("click",()=>openTripDialog());$("editTripBtn").addEventListener("click",()=>openTripDialog(true));$("tripForm").addEventListener("submit",saveTrip);$("addAttractionBtn").addEventListener("click",openFavoriteDialog);$("emptyAddBtn").addEventListener("click",openFavoriteDialog);$("confirmFavoritesBtn").addEventListener("click",addSelectedFavorites);
$("addDayBtn").addEventListener("click",async()=>{const t=currentTrip();if(t.days.length>=30)return;t.days.push({date:addDays(t.days.at(-1).date,1),items:[]});selectedDayIndex=t.days.length-1;showRoute=false;render();await saveItems();});
$("removeDayBtn").addEventListener("click",async()=>{const t=currentTrip(),d=currentDay();if(t.days.length<=1)return;if(d.items.length&&!confirm("這一天已安排景點，確定刪除整天及其中景點嗎？"))return;t.days.splice(selectedDayIndex,1);selectedDayIndex=Math.min(selectedDayIndex,t.days.length-1);showRoute=false;render();await saveItems();});
$("routeBtn").addEventListener("click",()=>{showRoute=!showRoute;renderMap();});$("routeGoogleBtn").addEventListener("click",openRouteInGoogleMaps);$("fitMapBtn").addEventListener("click",()=>{if(mapReady&&markers.length){const b=new google.maps.LatLngBounds();markers.forEach(m=>b.extend(m.getPosition()));map.fitBounds(b,48);}});
$("favoriteSearch").addEventListener("input",renderFavoriteChoices);$("favoriteCity").addEventListener("change",renderFavoriteChoices);document.querySelectorAll("[data-close]").forEach(b=>b.addEventListener("click",()=>$(b.dataset.close).close()));
$("tripList").addEventListener("click",e=>{const b=e.target.closest("[data-trip]");if(!b)return;currentTripId=Number(b.dataset.trip);selectedDayIndex=0;showRoute=false;render();});$("dayTabs").addEventListener("click",e=>{const b=e.target.closest("[data-day]");if(!b)return;selectedDayIndex=Number(b.dataset.day);showRoute=false;render();});
$("attractionList").addEventListener("click",e=>{const m=e.target.closest("[data-move]"),r=e.target.closest("[data-remove]");if(m)moveItem(m.dataset.id,Number(m.dataset.move));if(r)removeItem(r.dataset.remove);});
$("attractionList").addEventListener("dragstart",e=>{const c=e.target.closest("[data-item]");if(c){draggedItemId=c.dataset.item;e.dataTransfer.effectAllowed="move";}});$("attractionList").addEventListener("dragover",e=>{if(e.target.closest("[data-item]"))e.preventDefault();});$("attractionList").addEventListener("drop",e=>{e.preventDefault();const c=e.target.closest("[data-item]");if(c&&draggedItemId)reorder(draggedItemId,c.dataset.item);draggedItemId=null;});
init();window.addEventListener("resize",()=>{if(mapReady)google.maps.event.trigger(map,"resize");});
