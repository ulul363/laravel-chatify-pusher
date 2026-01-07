<div id="app">
    <ul>
        <li v-for="message in messages">
            {{ message }}
        </li>
    </ul>
</div>

<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
<script>
    // Aktifkan log Pusher di console
    Pusher.logToConsole = true;

    // Setup Pusher
    var pusher = new Pusher('42eb3fadccca0dd15b63', {
        cluster: 'ap1'
    });

    // Subscribe channel
    var channel = pusher.subscribe('my-channel');

    // Vue app
    const app = new Vue({
        el: '#app',
        data: {
            messages: [],
        },
        mounted() {
            // Bind event Laravel
            channel.bind('my-event', (data) => {
                this.messages.push(data.message); // ambil property message dari Laravel
            });
        }
    });
</script>