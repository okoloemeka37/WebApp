document.addEventListener('DOMContentLoaded', () => {


            window.Echo.channel('failed')
                .listen('.failed.messages', (event) => {

                    console.log(event)
                })


            
            
            })