import Alpine from 'alpinejs'

window.Alpine = Alpine

Alpine.data('rangeSlider', () => ({
  min: 0,
  max: 100,
  from: 10,
  to: 80,
  dragFrom: false,
  dragTo: false,

  init($refs, min, max, from, to) {
    this.min = min ?? this.min;
    this.max = max ?? this.max;
    this.from = from ?? this.from;
    this.to = to ?? this.to;

    window.addEventListener("mousemove", (e) => this.drag(e, $refs));
    window.addEventListener("touchmove", (e) => this.drag(e, $refs));
    window.addEventListener("mouseup", this.dragEnd.bind(this));
    window.addEventListener("touchend", this.dragEnd.bind(this));
  },

  getFromPos() {
    return ((this.from - this.min) / (this.max - this.min) * 100) + '%';
  },
  getToPos() {
    return ((this.to - this.min) / (this.max - this.min) * 100) + '%';
  },
  getWidth() {
    return ((Math.abs(this.to - this.from)) / (this.max - this.min) * 100) + '%';
  },
  getMinPos() {
    return (Math.min(this.from, this.to) - this.min) / (this.max - this.min) * 100 + '%';
  },
  drag($event, $refs) {
    if (!this.dragFrom && !this.dragTo) return;

    let x = $event.type === 'touchmove' ? $event.touches[0].clientX : $event.clientX;
    let rect = $refs.slider.getBoundingClientRect();
    let percentage = (x - rect.left) / rect.width;
    let pos = Math.round(this.min + percentage * (this.max - this.min));

    pos = Math.max(this.min, Math.min(pos, this.max));

    if (this.dragFrom) this.from = pos;
    if (this.dragTo) this.to = pos;
  },
  dragEnd() {
    this.dragFrom = false;
    this.dragTo = false;
  }
}));

Alpine.start();
