import { useState } from "react";
import "./styles/App.css";
import Lights from "./components/Lights";

function App() {
    const [lightsOn, setLightsOn] = useState<boolean>(true);

    function toggleLights() {
        setLightsOn(oldLightsOn => !oldLightsOn);
    }

    return (
        <main className={lightsOn ? "light" : "dark"}>
            <Lights
                lightsOn={lightsOn}
                onToggle={toggleLights}
            />
        </main>
    );
}

export default App;