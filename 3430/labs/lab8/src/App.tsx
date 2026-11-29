
import { useState } from "react";
import "./styles/App.css";
import Lights from "./components/Lights";
import EmojiList from "./components/EmojiList";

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

            <EmojiList lightsOn={lightsOn} />
        </main>
    );
}

export default App;
