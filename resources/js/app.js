import AOS from 'aos'
import 'aos/dist/aos.css'
import Alpine from 'alpinejs'
import Chart from 'chart.js/auto'
window.Chart = Chart

document.addEventListener('DOMContentLoaded', () => {
    AOS.init({ duration: 800, once: true, offset: 100 })
})

Alpine.data('invitationBuilder', () => ({
    activeSection: 'hero',
    preview: false,
    sections: [],

    init() {
        this.sections = [
            { id: 'hero', name: 'Hero / Cover', icon: '' },
            { id: 'couple', name: 'Profil Pasangan', icon: '' },
            { id: 'event', name: 'Info Acara', icon: '' },
            { id: 'countdown', name: 'Countdown', icon: '' },
            { id: 'story', name: 'Love Story', icon: '' },
            { id: 'gallery', name: 'Galeri Foto', icon: '' },
            { id: 'video', name: 'Video', icon: '' },
            { id: 'rsvp', name: 'RSVP', icon: '' },
            { id: 'wishes', name: 'Ucapan', icon: '' },
            { id: 'gift', name: 'Hadiah', icon: '' },
            { id: 'maps', name: 'Lokasi / Maps', icon: '' },
            { id: 'footer', name: 'Footer', icon: '' },
        ]
    },

    get currentSection() {
        return this.sections.find(s => s.id === this.activeSection)
    }
}))

Alpine.data('countdownTimer', () => ({
    days: 0,
    hours: 0,
    minutes: 0,
    seconds: 0,
    target: null,

    init() {
        if (this.$el.dataset.weddingDate) {
            this.target = new Date(this.$el.dataset.weddingDate).getTime()
            this.tick()
            setInterval(() => this.tick(), 1000)
        }
    },

    tick() {
        const now = new Date().getTime()
        const diff = this.target - now
        if (diff <= 0) return

        this.days = Math.floor(diff / (1000 * 60 * 60 * 24))
        this.hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
        this.minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))
        this.seconds = Math.floor((diff % (1000 * 60)) / 1000)
    }
}))

Alpine.data('musicPlayer', () => ({
    playing: false,
    audio: null,

    toggle() {
        if (!this.audio) {
            this.audio = new Audio('/audio/sample.mp3')
            this.audio.loop = true
        }
        if (this.playing) {
            this.audio.pause()
        } else {
            this.audio.play()
        }
        this.playing = !this.playing
    }
}))

Alpine.data('guestImport', () => ({
    fileName: null,
    preview: null,

    handleFile(event) {
        const file = event.target.files[0]
        if (!file) return
        this.fileName = file.name

        const reader = new FileReader()
        reader.onload = (e) => {
            const text = e.target.result
            const lines = text.split('\n').filter(l => l.trim())
            this.preview = lines.map(l => l.split(','))
        }
        reader.readAsText(file)
    }
}))

Alpine.data('galleryUpload', (uploadUrl, csrfToken) => ({
    dragover: false,
    files: [],
    previews: [],
    uploading: false,
    uploadProgress: 0,

    handleFiles(event) {
        const selectedFiles = Array.from(event.target.files)
        selectedFiles.forEach(file => {
            this.files.push(file)
            const reader = new FileReader()
            reader.onload = (e) => this.previews.push(e.target.result)
            reader.readAsDataURL(file)
        })
    },

    handleDrop(event) {
        this.dragover = false
        const droppedFiles = Array.from(event.dataTransfer.files).filter(f => f.type.startsWith('image/'))
        droppedFiles.forEach(file => {
            this.files.push(file)
            const reader = new FileReader()
            reader.onload = (e) => this.previews.push(e.target.result)
            reader.readAsDataURL(file)
        })
    },

    submitUpload() {
        if (!this.files.length || this.uploading) return
        this.uploading = true
        this.uploadProgress = 0
        const formData = new FormData()
        this.files.forEach(file => formData.append('files[]', file))
        fetch(uploadUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: formData
        })
        .then(() => { window.location.reload() })
        .catch(() => { alert('Upload gagal'); this.uploading = false })
    }
}))

Alpine.data('toastManager', () => ({
    toasts: [],

    add(type, message) {
        const id = Date.now()
        this.toasts.push({ id, type, message })
        setTimeout(() => this.remove(id), 4000)
    },

    remove(id) {
        this.toasts = this.toasts.filter(t => t.id !== id)
    }
}))

Alpine.start()


