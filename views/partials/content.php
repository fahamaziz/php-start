<div class="content-section">
    <div class="content-border">
        <div class="content-box"></div>
        <div class="content-box"></div>
        <div class="content-box"></div>
        <div class="content-box"></div>
        <div class="content-box"></div>
        <div class="content-box"></div>
        <div class="content-box"></div>
        <div class="content-box"></div>
        <div class="content-box"></div>
        <div class="content-box"></div>
    </div>
</div>

<style>
.content-section {
    width: 100%;
    padding: 20px;
    box-sizing: border-box;
}

.content-border {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
}

.content-box {
    min-height: 140px;
    border: 2px solid #333;
    border-radius: 8px;
    background: #fff;
}
</style>
