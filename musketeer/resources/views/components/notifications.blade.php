<div class="fixed top-4 right-4 z-50 space-y-2 w-72"
     x-data="{
         notifications: [],
         add(message, type = 'success') {
             const id = Date.now();
             this.notifications.push({ id, message, type });
             setTimeout(() => {
                 this.remove(id);
             }, 5000);
         },
         remove(id) {
             this.notifications = this.notifications.filter(n => n.id !== id);
         }
     }"
     @show-notification.window="add($event.detail.message, $event.detail.type)"
>
    <template x-for="notification in notifications" :key="notification.id">
        <div
            x-show="true"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-x-8"
            x-transition:enter-end="opacity-100 transform translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-x-0"
            x-transition:leave-end="opacity-0 transform translate-x-8"
            :class="{
                'bg-green-50 border-green-500 text-green-800': notification.type === 'success',
                'bg-blue-50 border-blue-500 text-blue-800': notification.type === 'info',
                'bg-yellow-50 border-yellow-500 text-yellow-800': notification.type === 'warning',
                'bg-red-50 border-red-500 text-red-800': notification.type === 'error'
            }"
            class="border-l-4 p-4 shadow-md rounded-r"
        >
            <div class="flex items-start">
                <div class="flex-shrink-0 mt-0.5">
                    <i class="fas"
                       :class="{
                           'fa-check-circle text-green-600': notification.type === 'success',
                           'fa-info-circle text-blue-600': notification.type === 'info',
                           'fa-exclamation-circle text-yellow-600': notification.type === 'warning',
                           'fa-times-circle text-red-600': notification.type === 'error'
                       }"></i>
                </div>
                <div class="ml-3">
                    <p x-text="notification.message"></p>
                </div>
                <button
                    @click="remove(notification.id)"
                    class="ml-auto -mt-1 text-gray-400 hover:text-gray-900"
                >
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </template>
</div>
