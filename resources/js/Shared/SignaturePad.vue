<template>
  <div class="signature-pad-container w-full h-48 relative">
    <canvas 
      ref="signaturePad"
      class="w-full h-full border border-gray-300 cursor-crosshair"
      @mousedown="startDrawing"
      @mousemove="draw"
      @mouseup="stopDrawing"
      @mouseleave="stopDrawing"
      @touchstart="startDrawing"
      @touchmove="draw"
      @touchend="stopDrawing"
    ></canvas>

    <div class="mt-2 flex space-x-2 absolute bottom-0 right-0 p-2 bg-white/70">
      <button 
        type="button" 
        @click="clearSignature" 
        class="text-sm text-red-600 hover:text-red-800"
      >
        {{ $t('Clear') }}
      </button>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      isDrawing: false,
      lastX: 0,
      lastY: 0,
      canvas: null,
      ctx: null,
    };
  },
  mounted() {
    this.canvas = this.$refs.signaturePad;
    this.ctx = this.canvas.getContext("2d");
    this.ctx.lineWidth = 2;
    this.ctx.lineCap = "round";
    this.ctx.strokeStyle = "#000";

    // ✅ Automatically match internal canvas resolution to rendered size
    this.resizeCanvas();

    window.addEventListener("resize", this.resizeCanvas);
  },
  beforeUnmount() {
    window.removeEventListener("resize", this.resizeCanvas);
  },
  methods: {
    resizeCanvas() {
      // Maintain drawn content if resizing
      const tempImage = this.canvas.toDataURL();
      const img = new Image();

      img.onload = () => {
        const rect = this.canvas.getBoundingClientRect();
        this.canvas.width = rect.width;
        this.canvas.height = rect.height;
        this.ctx.drawImage(img, 0, 0, rect.width, rect.height);
      };

      img.src = tempImage;
    },
    startDrawing(e) {
      this.isDrawing = true;
      const pos = this.getPosition(e);
      this.lastX = pos.x;
      this.lastY = pos.y;
    },
    draw(e) {
      if (!this.isDrawing) return;
      const pos = this.getPosition(e);
      this.ctx.beginPath();
      this.ctx.moveTo(this.lastX, this.lastY);
      this.ctx.lineTo(pos.x, pos.y);
      this.ctx.stroke();
      this.lastX = pos.x;
      this.lastY = pos.y;
    },
    stopDrawing() {
      this.isDrawing = false;
      this.$emit("signature-updated", this.getSignature());
    },
    clearSignature() {
      this.ctx.fillStyle = "white";
      this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
      this.ctx.beginPath();
      this.$emit("signature-updated", null);
    },
    getPosition(e) {
      const rect = this.canvas.getBoundingClientRect();
      const clientX = e.clientX || (e.touches && e.touches[0].clientX);
      const clientY = e.clientY || (e.touches && e.touches[0].clientY);
      return {
        x: clientX - rect.left,
        y: clientY - rect.top,
      };
    },
    getSignature() {
      return this.canvas.toDataURL("image/png");
    },
  },
};
</script>

<style scoped>
.signature-pad-container {
  position: relative;
}
</style>
