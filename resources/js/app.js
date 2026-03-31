import React from "react";
import ReactDOM from "react-dom/client";

// Example component
function ExampleWidget() {
  return <div style={{ padding: "10px", background: "#eee" }}>Hello React Widget!</div>;
}

// Mount React only if the div exists
const root = document.getElementById("react-app");
if (root) {
    ReactDOM.createRoot(root).render(<ExampleWidget />);
}
