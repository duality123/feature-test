import * as THREE from 'three';
import { FBXLoader } from 'three/addons/loaders/FBXLoader.js';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { CSS2DRenderer, CSS2DObject } from 'three/addons/renderers/CSS2DRenderer.js';

const scene = new THREE.Scene();
scene.background = new THREE.Color(0x000000);


const camera = new THREE.PerspectiveCamera(
  75,
  window.innerWidth / window.innerHeight,
  0.1,
  1000
);
camera.position.set(2.5, 1, 1.3);


const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setSize(window.innerWidth, window.innerHeight);
renderer.setPixelRatio(window.devicePixelRatio);
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1.2;
renderer.outputColorSpace = THREE.SRGBColorSpace;
document.body.appendChild(renderer.domElement);

const labelRenderer = new CSS2DRenderer();
labelRenderer.setSize(window.innerWidth, window.innerHeight);
labelRenderer.domElement.style.position = 'absolute';
labelRenderer.domElement.style.top = '0px';
labelRenderer.domElement.style.pointerEvents = 'none'; // biar ga ganggu mouse
document.body.appendChild(labelRenderer.domElement);

const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true;
controls.target.set(0, 0.3, 0);


scene.add(new THREE.AmbientLight(0xffffff, 0.6));

const keyLight = new THREE.DirectionalLight(0xffffff, 1);
keyLight.position.set(5, 10, 5);
keyLight.castShadow = true;
scene.add(keyLight);

const fillLight = new THREE.DirectionalLight(0xffffff, 0.6);
fillLight.position.set(-5, 5, 5);
scene.add(fillLight);

const backLight = new THREE.DirectionalLight(0xffffff, 0.8);
backLight.position.set(0, 5, -5);
scene.add(backLight);

const ground = new THREE.Mesh(
  new THREE.PlaneGeometry(10, 10),
  new THREE.ShadowMaterial({ opacity: 0.25 })
);
ground.rotation.x = -Math.PI / 2;
ground.receiveShadow = true;
scene.add(ground);

const loader = new FBXLoader();

function loadWood(scale, position) {
  loader.load('model/wood/wood.fbx', (fbx) => {

    fbx.scale.set(scale.x, scale.y, scale.z);
    fbx.position.set(position.x, position.y, position.z);

    fbx.traverse((child) => {
      if (child.isMesh) {
        child.castShadow = true;
        child.receiveShadow = true;
        child.material.roughness = 0.7;
        child.material.metalness = 0.05;
      }
    });

    scene.add(fbx);
  });
}

function createDimensionL(start, end, offset = 0.08, visualScale = 1) {
  const material = new THREE.LineBasicMaterial({ color: 0xffffff });

  // arah vector
  const dir = new THREE.Vector3().subVectors(end, start).normalize();

  const realLength = start.distanceTo(end);


  const scaledEnd = end.clone().add(
    dir.clone().multiplyScalar((visualScale - 1) * realLength)
  );


  const corner = new THREE.Vector3(start.x, scaledEnd.y, start.z);

  const offsetVec = new THREE.Vector3(offset, 0, 0);

  const s = start.clone().add(offsetVec);
  const c = corner.clone().add(offsetVec);
  const e = scaledEnd.clone().add(offsetVec);

  const geometry = new THREE.BufferGeometry().setFromPoints([s, c, e]);
  const line = new THREE.Line(geometry, material);
  scene.add(line);

  [s, c, e].forEach(p => {
    const cube = new THREE.Mesh(
      new THREE.BoxGeometry(0.025, 0.025, 0.025),
      new THREE.MeshBasicMaterial({ color: 0xffffff })
    );
    cube.position.copy(p);
    scene.add(cube);
  });

  const text = (Math.round(realLength * 100) / 100) + 'm';

  const mid = new THREE.Vector3().addVectors(s, e).multiplyScalar(0.5);
  mid.y += 0.05;

    const div = document.createElement('div');
    div.textContent = text;

    div.style.color = '#ffffff';
    div.style.fontSize = '14px'; 
    div.style.fontWeight = '700';
    div.style.fontFamily = 'Arial, Helvetica, sans-serif';

    div.style.textShadow = `
    -1px -1px 0 #000,
    1px -1px 0 #000,
    -1px  1px 0 #000,
    1px  1px 0 #000
    `;

    div.style.padding = '2px 6px';
    div.style.borderRadius = '3px';
  const label = new CSS2DObject(div);
  label.position.copy(mid);
  scene.add(label);
}


loadWood({ x: 2.12, y: 0.15, z: -0.25}, { x: 0, y: 0.1, z: 0.15 });
loadWood({ x: 1.58, y: 0.15, z: 0.25 }, { x: 0, y: 0.1, z: 0.65 });
loadWood({ x: 1.4, y: 0.08, z: 0.2 }, { x: 0, y: 0.32, z: 0.6 });

//small
createDimensionL(
  new THREE.Vector3(1.35, 0.26, 0.4),
  new THREE.Vector3(1.35, 0.26, 0.8),
);

createDimensionL(
  new THREE.Vector3(1.35, 0.2, 0.4),
  new THREE.Vector3(1.35, 0.4, 0.4),
  
);

createDimensionL(
  new THREE.Vector3(1.35,0.27, 0.8),
  new THREE.Vector3(-0.65, 0.27, 0.8),
);

createDimensionL(
  new THREE.Vector3(1.35, 0.25, 0.65),
  new THREE.Vector3(1.37, 0.25, 0.65),
  0.08,
  7
);

///med
createDimensionL(
  new THREE.Vector3(1.5, -0.05, 0.9),
  new THREE.Vector3(-0.5, -0.05, 0.9),
);

createDimensionL(
  new THREE.Vector3(1.5, -0.05,0.4),
  new THREE.Vector3(1.5, -0.05, 0.9),
);
createDimensionL(
  new THREE.Vector3(2.04, -0.05, 0.4),
  new THREE.Vector3(1.5, -0.05, 0.4),
);
createDimensionL(
  new THREE.Vector3(2.04, -0.05,-0.08),
  new THREE.Vector3(2.04, -0.05, 0.42),
);

createDimensionL(
  new THREE.Vector3(2.05, -0.05, -0.09),
  new THREE.Vector3(2.05, 0.25, -0.09),
  
);

createDimensionL(
  new THREE.Vector3(2.05, 0.25, -0.1),
  new THREE.Vector3(-0.95, 0.25, -0.1),
);
//const axesHelper = new THREE.AxesHelper(5); 
//axesHelper.position.set(-0.1, 1, 1);
//scene.add(axesHelper);
// ANIMATE
function animate() {
  controls.update();
  renderer.render(scene, camera);

  // 🔥 IMPORTANT: render labels too
  labelRenderer.render(scene, camera);
}

renderer.setAnimationLoop(animate);

// RESPONSIVE
window.addEventListener('resize', () => {
  camera.aspect = window.innerWidth / window.innerHeight;
  camera.updateProjectionMatrix();

  renderer.setSize(window.innerWidth, window.innerHeight);
  labelRenderer.setSize(window.innerWidth, window.innerHeight);
});