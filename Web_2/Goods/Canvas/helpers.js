function random(a, b) {
    return Math.floor(Math.random() * (b - a + 1)) + a;
}

// Collision detection
function isCollide(cloud) {
    if (
        plane.x >= cloud.x &&
        plane.x <= cloud.x + cloud.width &&
        plane.y >= cloud.y &&
        plane.y <= cloud.y + cloud.height
    )
        return true;
    else if (
        plane.x >= cloud.x &&
        plane.x <= cloud.x + cloud.width &&
        plane.y + plane.height >= cloud.y &&
        plane.y + plane.height <= cloud.y + cloud.height
    )
        return true;
    else if (
        plane.x + plane.width >= cloud.x &&
        plane.x + plane.width <= cloud.x + cloud.width &&
        plane.y >= cloud.y &&
        plane.y <= cloud.y + cloud.height
    )
        return true;
    else if (
        plane.x + plane.width >= cloud.x &&
        plane.x + plane.width <= cloud.x + cloud.width &&
        plane.y + plane.height >= cloud.y &&
        plane.y + plane.height <= cloud.y + cloud.height
    )
        return true;

    return false;
}