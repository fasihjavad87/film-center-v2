<div x-data="confirmModal()" x-cloak>
    {{-- بک‌گراند مودال --}}
    <div x-show="showConfirmModal"
         x-transition.opacity.duration.300ms
         @click.self="closeModal()"
         class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4">

        {{-- مودال اصلی --}}
        <div x-show="showConfirmModal"
             x-transition.scale.duration.300ms
             class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-xs w-full sm:max-w-md flex flex-col transform transition-all duration-300">

            {{-- هدر مودال --}}
            <div class="flex flex-col">
                <div class="flex items-center gap-x-1.5">
                    <div class="p-2 rounded-full flex-shrink-0"
                         :class="{
                             'bg-red-100': modalType === 'delete',
                             'bg-yellow-100': modalType === 'approval',
                             'bg-blue-100': modalType === 'visibility',
                             'bg-orange-100': modalType === 'spoiler'
                         }">
                        {{-- آیکون‌ها --}}
                        <svg x-show="modalType === 'delete'" class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>

                        <svg x-show="modalType === 'approval'" class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>

                        <svg x-show="modalType === 'visibility'" class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>

                        <svg x-show="modalType === 'spoiler'" class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>

                    {{-- عنوان --}}
                    <h3 class="text-lg leading-6 font-bold"
                        :class="{
                            'text-red-600 dark:text-red-400': modalType === 'delete',
                            'text-yellow-600 dark:text-yellow-400': modalType === 'approval',
                            'text-blue-600 dark:text-blue-400': modalType === 'visibility',
                            'text-orange-600 dark:text-orange-400': modalType === 'spoiler'
                        }"
                        x-text="modalTitle">
                    </h3>
                </div>

                {{-- متن مودال --}}
                <div class="mt-3 mr-4">
                    <p class="text-sm text-gray-700 dark:text-gray-300" x-text="modalContent"></p>
                </div>
            </div>

            {{-- فوتر و دکمه‌ها --}}
            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                <button x-on:click="closeModal()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition duration-150 cursor-pointer">
                    لغو
                </button>
                <button x-on:click="confirmAction()"
                        class="px-4 py-2 text-sm font-medium text-white rounded-lg hover:opacity-90 transition duration-150 shadow-md cursor-pointer"
                        :class="confirmBtnClasses"
                        x-text="confirmBtnText">
                </button>
            </div>
        </div>
    </div>

    {{-- JS Alpine --}}
    <script>
        function confirmModal() {
            return {
                showConfirmModal: false,
                modalType: '',
                modalCommentId: null,
                modalUserName: '',
                modalCurrentStatus: '',
                modalNewStatus: '',
                modalTitle: '',
                modalContent: '',
                confirmBtnText: '',
                confirmBtnClasses: '',

                init() {
                    window.addEventListener('open-confirm-modal', (event) => {
                        this.openModal(event.detail);
                    });
                },

                openModal(detail) {
                    this.modalType = detail.type;
                    this.modalCommentId = detail.commentId;
                    this.modalUserName = detail.userName || 'کاربر حذف شده';
                    this.modalCurrentStatus = detail.currentStatus || '';
                    this.modalNewStatus = detail.newStatus || '';
                    this.modalTitle = this.getModalTitle();
                    this.modalContent = this.getModalContent();
                    this.confirmBtnText = this.getConfirmButtonText();
                    this.confirmBtnClasses = this.getConfirmButtonClasses();

                    this.showConfirmModal = true;
                    document.body.style.overflow = 'hidden';
                },

                closeModal() {
                    this.showConfirmModal = false;
                    document.body.style.overflow = 'auto';
                    this.resetModal();
                },

                resetModal() {
                    this.modalType = '';
                    this.modalCommentId = null;
                    this.modalUserName = '';
                    this.modalCurrentStatus = '';
                    this.modalNewStatus = '';
                    this.modalTitle = '';
                    this.modalContent = '';
                    this.confirmBtnText = '';
                    this.confirmBtnClasses = '';
                },

                getModalTitle() {
                    const titles = {
                        'delete': 'تأیید حذف کامنت',
                        'approval': 'تغییر وضعیت تایید',
                        'visibility': 'تغییر وضعیت نمایش',
                        'spoiler': 'تغییر وضعیت اسپویل'
                    };
                    return titles[this.modalType] || 'تأیید عملیات';
                },

                getModalContent() {
                    const contents = {
                        'delete': `آیا مطمئن هستید که می‌خواهید کامنت کاربر «${this.modalUserName}» را حذف کنید؟ این عمل غیرقابل بازگشت است.`,
                        'approval': `آیا می‌خواهید وضعیت تایید کامنت کاربر «${this.modalUserName}» را از «${this.modalCurrentStatus}» به «${this.modalNewStatus}» تغییر دهید؟`,
                        'visibility': `آیا می‌خواهید وضعیت نمایش کامنت کاربر «${this.modalUserName}» را از «${this.modalCurrentStatus}» به «${this.modalNewStatus}» تغییر دهید؟`,
                        'spoiler': `آیا می‌خواهید وضعیت اسپویل کامنت کاربر «${this.modalUserName}» را از «${this.modalCurrentStatus}» به «${this.modalNewStatus}» تغییر دهید؟`
                    };
                    return contents[this.modalType] || 'آیا از انجام این عمل مطمئن هستید؟';
                },

                getConfirmButtonText() {
                    const texts = {
                        'delete': 'حذف کامنت',
                        'approval': 'تغییر وضعیت',
                        'visibility': 'تغییر وضعیت',
                        'spoiler': 'تغییر وضعیت'
                    };
                    return texts[this.modalType] || 'تأیید';
                },

                getConfirmButtonClasses() {
                    const classes = {
                        'delete': 'bg-red-600 shadow-red-500/50',
                        'approval': 'bg-yellow-600 shadow-yellow-500/50',
                        'visibility': 'bg-blue-600 shadow-blue-500/50',
                        'spoiler': 'bg-orange-600 shadow-orange-500/50'
                    };
                    return classes[this.modalType] || 'bg-gray-600';
                },

                confirmAction() {
                    if (this.modalCommentId && this.modalType) {
                        Livewire.dispatch('executeCommentAction', {
                            type: this.modalType,
                            commentId: this.modalCommentId
                        });
                    }
                    this.closeModal();
                }
            }
        }
    </script>
</div>
