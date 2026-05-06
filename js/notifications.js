/**
 * Get Pending Notifications
 */
const send_notif = () =>{

    if("Notification" in window){
        if(Notification.permission === 'granted'){
            $.ajax({
                url:"get_notifications.php",
                dataType:'json',
                error: err => {
                    console.error(err)
                },
                success:function(data){
                    Object.values(data).forEach(notif => {
                       
                                var notif_data = {}
                                notif_data.icon = "http://localhost/S-BVMKSMS/images/S-BVMK ICON.png"; 
                                notif_data.body = notif.description; 
                                var webNotification = WebPushNotification(notif.title, notif.url, notif_data)
                                // console.log(webNotification)
                                if(webNotification !== undefined){
                                    /**
                                     * Update Notification
                                     */
                                    update_notification(notif.id)
                                }
                         
                    })
                },
                complete: ()=>{

                    setTimeout(()=>{
                        send_notif();
                    }, 30000)
                    
                }
            })
        }
    }
    
}

/**
 * Update Notification to sent
 * @param {int(notfication ID)} $id 
 * @returns 
 */

const update_notification = ($id) =>{
    return $.ajax({
        url:"update_notification.php",
        method:'POST',
        data:{id:$id},
        dataType:'json',
        error:err=>{
            console.error(err)
        },
        success:function(response){
            if(!!response.status){
                if(response.status == 'success'){
                    console.log(`Notification [${$id}] has been updated to sent.`)
                }else{
                    console.error(response)
                }
            }else if(!!response.error){
                console.error(response.error)
            }else{
                console.error(response)
            }
        }
    })
}

window.wpn_ask_permission = function (){
    if(!("Notification" in window)){
        alert("Your browser does not support Desktop Notification.");
        console.error("Your browser does not support Desktop Notification.");
    }else{
        console.log(Notification.permission)
        if(Notification.permission !== 'granted' && Notification.permission !== 'denied'){
            Notification.requestPermission().then( permission =>{
                if(permission ==='granted'){
                    alert("Notification Permission is granted");
                }else if(permission ==='denied'){
                    alert("Notification Permission is not granted");
                }
                location.reload();
            } )
        }
    }
}

window.WebPushNotification = function (title="", $action="", data = {}){
    var notification ;
    if(("Notification" in window)){
        if(Notification.permission === 'default'){
            wpn_ask_permission()
        }else if(Notification.permission === 'granted'){
            notification = new Notification(title,data)

            notification.onclick = (event) => {
                window.open($action)
            }
        }
    }

    return notification;
}