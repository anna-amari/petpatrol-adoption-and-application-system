<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trivia Pet Quiz</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
      :root {
        --default-bg: #29786A;
        --default-bg-bottom: #2B9884;
        --default-accent: #30987F;
        --card-01-bg: #213D85;  
        --card-02-bg: #602F73;
        --card-03-bg: #16565E;
        --card-04-bg: #45413D;
        --card-05-bg: #373850;
        
        --card-01-bg-bottom: #2A78B1;
        --card-02-bg-bottom: #8E318B;
        --card-03-bg-bottom: #14826E;
        --card-04-bg-bottom: #715E48;
        --card-05-bg-bottom: #373850;
        
        --card-01-bg-alt: #2A78B1;
        --card-02-bg-alt: #8E318B;
        --card-03-bg-alt: #14826E;
        --card-04-bg-alt: #715E48;
        --card-05-bg-alt: #373850;
        
        --card-01-accent: #2682D7;
        --card-02-accent: #B04376;
        --card-03-accent: #5CA779;
        --card-04-accent: #B87762;
        --card-05-accent: #A84F4F;
        
        --card-01-light: #EAEEEF;
        --card-02-light: #EAEEEF;
        --card-03-light: #EAEEEF;
        --card-04-light: #EAEEEF;
        --card-05-light: #EAEEEF;
        
        --color-text: #999999;
        --color-wrong: #ffeaea;
        --color-correct: #e4ffee;
        --color-correct-bright: #30987F;
        --color-incorrect-bright: #ed4141;
        
        --max-width: 400px;
        --max-card-height: 516px;
      }

      /* 
        SCSS Variables converted to static values:
        $transition-delay-ms: 2000ms;
        $transition-delay-summary-ms: 2600ms;
        $transition-dur-ms: 600ms;
        $transition-dur-intro: 400ms;
        $transition-dur-cards-in: 300ms;
        $transition-delay-cards-in: 300ms;
        $transition-dur-result: 800ms; (Note: this specific variable wasn't directly used in the provided CSS rules)
        $opacity-first-stacked: 0.4;
        $opacity-second-stacked: 0.2;
        $opacity-third-stacked: 0;
        $translate-z-first-stacked: -60px; (Note: this value is used directly)
      */

      * {
        box-sizing: border-box;
      }

      html, body {
        margin: 0;
        padding: 0;
        overflow: hidden;
      }

      body {  
        counter-reset: points answered points-show;
        font-family: 'DM Sans', sans-serif;
        /* font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; */ /* Overridden by DM Sans for consistency */
        color: #222;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background-image:  linear-gradient(to bottom, var(--default-bg), var(--default-bg-bottom));;
      }

      /* Background gradient cards */
      .bg-card--01 {
        background-image: linear-gradient(to bottom, var(--card-01-bg), var(--card-01-bg-bottom));
      }

      .bg-card--02 {
        background-image: linear-gradient(to bottom, var(--card-02-bg), var(--card-02-bg-bottom));
      }

      .bg-card--03 {
        background-image: linear-gradient(to bottom, var(--card-03-bg), var(--card-03-bg-bottom));
      }

      .bg-card--04 {
        background-image: linear-gradient(to bottom, var(--card-04-bg), var(--card-04-bg-bottom));
      }

      .bg-card--05 {
        background-image: linear-gradient(to bottom, var(--card-05-bg), var(--card-05-bg-bottom));
      }

      .bg-card {
        position: fixed;
        top: 0;
        left: -9999px;
        right: -9999px;
        bottom: 0;
        opacity: 0;
        transition: opacity 600ms; /* $transition-dur-ms */
        transition-delay: 300ms; /* $transition-delay-cards-in */
      }

      .submit {
        display: flex;
        height: 40px;
        width: 120px;
        background-color: black;
        appearance: none;
        border: none; /* Added to remove default checkbox border */
        color: white;
        align-items: center;
        justify-content: center;
        margin-top: 16px;
        justify-self: flex-end;
        pointer-events: none;
        opacity: 0.6;
        border-radius: 20px;
        font-weight: 500;
        font-size: 16px;
        margin: auto;
        filter: saturate(0.1);
        transition: background-color 250ms;
        cursor: pointer; /* Added for better UX */
        
        &::before {
          content: 'Next';
        }
        
        &:checked {
          pointer-events: none !important;
        }
      }

      .option {
        &:checked {
          /* background-color: red; */ /* This seemed like a debug style, specific card styles handle this */
        }
      }


      .card:has(.option:checked) .submit {
        pointer-events: all;
        opacity: 1;
        filter: saturate(1);
      }

      .status {
        position: absolute;
        display: flex;
        flex-direction: column;
        align-items: center;
        top: 20px;
        width: 100%;
        padding: 0 90px;
        z-index: 1;
        opacity: 0;
        transition: opacity 300ms; /* $transition-dur-cards-in */
        transition-delay: 300ms; /* $transition-delay-cards-in */
        
        .title {
          text-align: center;
          padding-bottom: 20px;
          margin: 0;
          color: white;
          font-size: 18px;
        }
        
        .status-bar {
          width: 100%;
          height: 6px;
          border-radius: 3px;
          background-color: rgba(0, 0, 0, 0.4);
          background-color: var(--card-01-light);
          
          span {
            display: block;
            height: 100%;
            width: 5%;
            position: relative;
            background-color: var(--card-01-accent);
            border-radius: 3px;
            transition: all 300ms;
            transition-delay: 300ms; /* $transition-delay-cards-in */
          }
        }
      }

      .bg {
        position: absolute;
        width: 200vw;
        height: 300px;
        background-image: linear-gradient(to top, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.12));
        pointer-events: none;
        z-index: 0;
        left: -9999px;
        right: -9999px;
        margin: auto;
        transform-origin: 50% 50%;
      }

      .bg-wrapper {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        overflow: visible;
      }

      .bg--alt-01 {
        transform: rotate(25deg);
        top: 50%;
      }

      .bg--alt-02 {
        top: 37%;
        transform: rotate(-25deg);
      }

      .bg--alt-03 {
        top: 55%;
        transform: rotate(-25deg);
      }

      .device {
        min-width: 330px;
        min-height: 700px;
        width: calc(100vw - 60px);
        height: 100svh;
        max-height: 100svh;
        max-width: var(--max-width);
        margin: auto;
        /* overflow: hidden; */
        position: relative;
        top: 0;
        /* background-image: linear-gradient(to bottom, var(--default-bg), var(--default-bg-bottom)); */
        perspective: 1000px;
        perspective-origin: 50% 50%;
        z-index: 0;
      }

      .cards {
        position: relative;
        margin: auto;
        width: 100%;
        height: 100%;
        max-width: var(--max-width);
        opacity: 0;
        perspective: 1000px;
        perspective-origin: 50% 100%;
        z-index: 2;
      }

      .card {
        width: 100%;
        height: var(--max-card-height);
        left: 0;
        right: 0;
        margin: auto;
        top: 0;
        bottom: 0;
        display: flex;
        background-color: var(--default-bg);
        position: absolute;
        border-radius: 12px;
        overflow: hidden;
        z-index: 1;
        transition: all 600ms; /* $transition-dur-ms */
        transition-delay: 300ms; /* $transition-delay-cards-in */
      }

      .card-inner {
        background-color: var(--card-01-light);
        flex: 1;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
      }

      .card-image {
        aspect-ratio: 1.8/1;
        max-height: 200px;
        background-color: var(--card-01-bg-alt);
        
        img {
          width: calc(100% + 1px); /* weird 1px line bug squasher */
          object-fit: cover;
          height: 100%;
          display: block;
        }
      }

      .card-question-number {
        background-color: var(--card-01-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 24px;
        color: white;
        width: 43px;
        height: 43px;
        position: absolute;
        border-radius: 50%;
        left: 0;
        right: 0;
        margin: auto;
        top: -20px;
        border: 2px solid var(--card-01-light);
      }

      .card-details {
        position: relative;
        padding: 12px;
        display: flex;
        flex-direction: column;
        flex: 1;
      }

      .device {
        transition: all 600ms; /* $transition-dur-ms */
        transition-delay: 2000ms; /* $transition-delay-ms */
      }

      .card > * {
        position: relative;
        z-index: 1;
      }

      .card h3 {
        margin: 0;
        padding: 0.9em 1em 1em;
        text-align: center;
        font-size: 22px;
        line-height: 1.2;
        /* font-family: 'DM Serif Display', serif; */
      }

      .options > label {
        border: 1px solid #ddd;
        border-top: none;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        position: relative;
        background-color: white;
        user-select: none;
        cursor: pointer;
        
        &:active {
          background-color: #f1f1f1;
        }
        
        &:first-child {
          margin-top: 0;
          border-top: 1px solid #ddd;
          border-radius: 12px 12px 0 0;
        }
        
        &:last-child {
          border-radius: 0 0 12px 12px;
        }
      }

      .option {
        position: relative;
        appearance: none;
        border: 1px solid #ddd;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
        flex-shrink: 0; /* Prevent shrinking */
        
        &:checked {
          background-color: var(--card-01-accent);
          border-color: var(--card-01-accent);
          
          &::after {
            position: absolute;
            height: 8px;
            width: 8px;
            background-color: white;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            margin: auto;
            content: '';
            display: block;
            z-index: 1;
          }
        }
      }

      body:has(.intro-done:checked) {
        .intro {
          pointer-events: none;
          animation: animateOutIntro 400ms forwards; /* $transition-dur-intro */
        }
        
        .cards {
          animation: animateInCards 300ms forwards; /* $transition-dur-cards-in */
          animation-delay: 300ms; /* $transition-delay-cards-in */
        }
        
        .device {
          background-color: var(--card-01-bg);
        }
      }

      body:has(.intro-done:not(:checked)) {
        .cards {
          opacity: 0;
        }
        
        .status-bar {
          opacity: 0;
        }
      }

      /* Intro */
      .intro {
        position: absolute;
        width: 100%;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        margin: auto;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px; /* Add some padding for smaller screens */
      }

      .intro-panel {
        background-color: #fff;
        border-radius: 8px;
        overflow: hidden;
        max-width: 100%; /* Ensure it fits */
        /* height: 400px; */ /* Allow height to be flexible */
        display: flex;
        flex-direction: column;
        box-shadow: 0 3px 24px rgba(0, 0, 0, 0.2);
        
        h2 {
          font-weight: 700;
          margin: 0;
          font-size: 28px;
          text-align: center;
          
          em {
            font-weight: 300;
          }
        }
        
        p {
          color: #777;
          margin: 0;
          padding: 1em 0 2em;
          line-height: 1.4;
          text-align: center;
          font-weight: 400;
        }
      }

      .intro-panel-text {
        display: flex; /* Added for centering */
        flex-direction: column;
        align-items: center;
        padding: 32px; 
        background-image: linear-gradient(to top, #EFF1F5, #FFFFFF);
        
        p {
          text-wrap: balance;
        }
      }

      .intro-panel-images {
        display: grid;
        flex: 1;
        min-height: 150px; /* Give images some minimum space */
        grid-template-columns: repeat(4, 1fr);
        grid-template-rows: repeat(2, 1fr);
        grid-row-gap: 2px;
        grid-column-gap: 2px;
        
        > div {
          background-color: #ccc;
          background-size: cover;
          background-position: center 0;
        }

        
        > :nth-child(1) {
          /* background-image: url('https://assets.codepen.io/215059/css-query-02.jpg'); */
          background-image: url('https://assets.codepen.io/215059/card-intro-earth.jpg');
          grid-column-start: 1;
          grid-column-end: 3;
          grid-row-start: 1;
          grid-row-end: 3;
        }
        
        > :nth-child(2) {
          background-image: url('https://assets.codepen.io/215059/card-intro-arch_2.jpg');
          grid-column-start: 3;
          grid-column-end: 3;
          grid-row-start: 1;
          grid-row-end: 3;
        }
        
        > :nth-child(3) {
          background-image: url('https://assets.codepen.io/215059/card-intro-geo.jpg');
        }
        
        > :nth-child(4) {
          background-image: url('https://assets.codepen.io/215059/card-intro-sport.jpg');
        }
      }

      .intro-done {
        position: relative;
        appearance: none;
        border: none; /* Remove default checkbox border */
        width: 130px;
        height: 40px;
        border-radius: 6px;
        background-color: var(--default-accent);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 16px;
        margin: auto;
        padding-right: 20px;
        cursor: pointer;
        
        &::after {
          position: absolute;
          right: 12px;
          top: 0;
          bottom: 0;
          width: 20px;
          margin: auto;
          height: 14px;
          content: "";
          display: block;
          background-repeat: no-repeat;
          background-position: 50%;
          background-image: url("https://assets.codepen.io/215059/arrow-vector.svg");
        }
        
        &::before {
          content: "Let's go";
        }
      }


      /* Summary */
      .summary {
        position: absolute;
        width: calc(100% - 64px);
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 0;
        margin: auto;
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
      }
        
      .summary-panel {
        background-color: #fff;
        border-radius: 8px;
        overflow: hidden;
        flex: 1;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        /* opacity: 1 !important; */
        opacity: 0;
        padding: 32px;
        box-shadow: 0 3px 24px rgba(0, 0, 0, 0.2);
        transition: opacity 300ms;
        transition-delay: 2600ms; /* $transition-delay-summary-ms */
        
        .points-show {
          height: 48px;
          width: 48px;
          position: absolute;
          border-radius: 50%;
          display: flex;
          color: white;
          background-color: var(--card-05-accent);
          align-items: center;
          justify-content: center;
          left: 0;
          right: 0;
          margin: auto;
          font-size: 24px;
          font-weight: 700;
          top: 32px; /* Adjust position relative to padding */
        }
        
        h2 {
          text-align: center;
          font-weight: 700; /* Corrected from font-size: 700 */
          font-size: 30px;
          margin-top: 68px;
          margin-bottom: 0.5em;
        }
        
        p {
          color: var(--color-text);
          text-align: center;
          margin: 0;
        }
      }
        

      /* Card specific styles */
      .card:nth-child(1) {
        z-index: 10;
        
        .card-question-number {
          background-color: var(--card-01-accent);
        }
        
        .submit, .option:checked {
          background-color: var(--card-01-accent);
          border-color: var(--card-01-accent);
        }
      }

      .card:nth-child(2) {
        z-index: 9;
        
        .card-question-number {
          background-color: var(--card-02-accent);
        }
        
        .submit, .option:checked {
          background-color: var(--card-02-accent);
          border-color: var(--card-02-accent);
        }
      }

      .card:nth-child(3) {
        z-index: 8;
        
        .card-question-number {
          background-color: var(--card-03-accent);
        }
        
        .submit, .option:checked {
          background-color: var(--card-03-accent);
          border-color: var(--card-03-accent);
        }
      }

      .card:nth-child(4) {
        z-index: 7;
        
        .card-question-number {
          background-color: var(--card-04-accent);
        }
        
        .submit, .option:checked {
          background-color: var(--card-04-accent);
          border-color: var(--card-04-accent);
        }
      }

      .card:nth-child(5) {
        z-index: 6;
        
        .card-question-number {
          background-color: var(--card-05-accent);
        }
        
        .submit, .option:checked {
          background-color: var(--card-05-accent);
          border-color: var(--card-05-accent);
        }
      }

      /* Incrementers */
      .card:has(.option:checked):has(.submit:checked) {
        counter-increment: answered;
      }

      .card:has(.answer:checked):has(.submit:checked) {
        counter-increment: points-show answered; /* points-show was original, if only points is needed, change here */
      }

      .card:has(.option.answer:checked) {
         /* counter-increment: points; */ /* This counter is for visual display on correct answer, points-show is used in summary */
      }

      /* Animate out checked */
      .card:has(.option:checked):has(.submit:checked) {
        animation: animateOut 300ms forwards; /* todo - out variable ms */
        animation-delay: 2000ms; /* $transition-delay-ms */
        pointer-events: none;
      }

      /* Animate in following cards checked */
      /* Animate the first stacked card */
      .card:has(.option:checked):has(.submit:checked) + .card:has(.submit:not(:checked)) {
        animation: animateInFirst 600ms forwards; /* $transition-dur-ms */
        animation-delay: 2000ms; /* $transition-delay-ms */
        transform: translateZ(-60px);
        
        .card-inner {
          opacity: 0.4; /* $opacity-first-stacked */
          animation: animateInFirstInner 600ms forwards; /* $transition-dur-ms */
          animation-delay: 2000ms; /* $transition-delay-ms */
        }
      }

      /* Animate the second stacked card */
      .card:has(.option:checked):has(.submit:checked) + .card:has(.submit:not(:checked)) + .card:has(.submit:not(:checked)) {
        animation: animateInSecond 600ms forwards; /* $transition-dur-ms */
        animation-delay: 2000ms; /* $transition-delay-ms */
        transform: translateZ(-120px);
        
        .card-inner {
          opacity: 0.2; /* $opacity-second-stacked */
          animation: animateInSecondInner 600ms forwards; /* $transition-dur-ms */
          animation-delay: 2000ms; /* $transition-delay-ms */
        }
      }

      /* Animate the third stacked card */
      .card:has(.option:checked):has(.submit:checked) + .card:has(.submit:not(:checked)) + .card:has(.submit:not(:checked)) + .card:has(.submit:not(:checked)) {
        animation: animateInThird 600ms forwards; /* $transition-dur-ms */
        animation-delay: 2000ms; /* $transition-delay-ms */
        transform: translateZ(-180px);
        
        .card-inner {
          opacity: 0; /* $opacity-third-stacked */
          animation: animateInThirdInner 600ms forwards; /* $transition-dur-ms */
          animation-delay: 2000ms; /* $transition-delay-ms */
        }
      }

      /* Checked states */

      /* First card not submitted, first stacked card */
      .card:nth-child(1):has(.submit:not(:checked)) + .card {
        transform: translateZ(-60px);
        
        .card-inner {
          opacity: 0.4; /* $opacity-first-stacked */
        }
        
        .card-image img {
          opacity: 0;
        }
      }

      /* First card not submitted, second stacked card */
      .card:nth-child(1):has(.submit:not(:checked)) + .card + .card {
        transform: translateZ(-120px);
        
        .card-inner {
          opacity: 0.2; /* $opacity-second-stacked */
        }
        
        .card-image img {
          opacity: 0;
        }
      }

      /* First card not submitted, third (last visible) stacked card */
      .card:nth-child(1):has(.submit:not(:checked)) + .card + .card + .card {
        transform: translateZ(-180px);
        
        .card-inner {
          opacity: 0; /* $opacity-third-stacked */
        }
        
        .bg-card--01 { /* This might need to be dynamic if intro is not shown */
          /* opacity: 1; */
        }
      }

      /* Hide cards after the third initially visible */
      .card:nth-child(1):has(.submit:not(:checked)) ~ .card:nth-child(n+5) {
         opacity: 0;
      }
      
      /* Hide cards after the current + 3 visible stacked */
      .card:has(.option:checked):has(.submit:checked) + .card + .card + .card ~ .card:not(:has(.submit:checked)) {
        opacity: 0;
      }


      /* Animate correct results */
      .card:has(.answer:checked):has(.submit:checked) {
        label:has(.answer) {
          background-color: var(--color-correct) !important;
        }
        
        /* Show the correct answer */
        label:has(.answer)::before {
          opacity: 1;
        }
      }

      /* Animate incorrect results */
      .card:has(.option:checked):not(:has(.answer:checked)):has(.submit:checked) {
        label:has(.option:checked) {
          background-color: var(--color-wrong) !important;
        }
        
        /* Show the correct answer */
        label:has(.answer)::before {
          opacity: 1;
        }
        
        /* Show the incorrect answer choice */
        label:not(:has(.answer)):has(input:checked)::before {
          opacity: 1;
        }
      }


      /* Labels with an answer should have a pseudo element */
      label:has(.answer)::before,
      label:not(:has(.answer)):has(input:checked)::before {
        position: absolute;
        top: 0;
        right: 8px;
        bottom: 0;
        margin: auto;
        width: 24px;
        height: 24px;
        background-color: var(--color-correct-bright);
        display: inline-flex;
        border-radius: 50%;
        content: '✓';
        color: white;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s 2000ms; /* $transition-delay-ms for reveal */
      }

      /* Style for incorrect choice */
      .card:has(.option:checked):not(:has(.answer:checked)):has(.submit:checked) label:not(:has(.answer)):has(input:checked)::before {
        background-color: var(--color-incorrect-bright);
        content: '✗';
      }


      /* Intro done */
      body:has(.intro-done:checked) {
        .status {
          opacity: 1;
        }
      }

      /* First card active */
      body:has(.card:nth-child(1) .submit:not(:checked)):has(.intro-done:checked) {
        .status-bar span {
          background-color: var(--card-01-accent);
          width: 20%;
        }
        
        .bg-card--01 {
          opacity: 1;
        }

        .card { /* This could be more specific if needed */
          /* background-color: var(--card-01-bg-bottom); */
        }
      }

      /* Second card active */
      body:has(.card:nth-child(1) .submit:checked):has(.card:nth-child(2) .submit:not(:checked)) {
        .bg-card {
          transition-delay: 2000ms; /* $transition-delay-ms */
        }
        
        .card {
          transition-delay: 2000ms; /* $transition-delay-ms */
        }
        
        .status-bar span {
          background-color: var(--card-02-accent);
          width: 40%;
          transition-delay: 2000ms; /* $transition-delay-ms */
        }
        
        .device {
          background-color: var(--card-02-bg);
        }
        
        /* .card-image {
          background-color: var(--card-02-bg);
        } */
        
        /* .card {
          background-color: var(--card-02-bg-bottom);
        } */
        
        .bg-card--01 { opacity: 0; }
        .bg-card--02 { opacity: 1; }
      }

      /* Third card active */
      body:has(.card:nth-child(2) .submit:checked):has(.card:nth-child(3) .submit:not(:checked)) {
        .status-bar span {
          background-color: var(--card-03-accent);
          width: 60%;
          transition-delay: 2000ms; /* $transition-delay-ms */
        }
        
        .device {
          background-color: var(--card-03-bg);
        }
        
        /* .card {
          background-color: var(--card-03-bg-bottom);
        } */
        .bg-card--02 { opacity: 0; }
        .bg-card--03 { opacity: 1; }
      }

      /* Fourth card active */
      body:has(.card:nth-child(3) .submit:checked):has(.card:nth-child(4) .submit:not(:checked)) {
        .status-bar span {
          background-color: var(--card-04-accent);
          width: 80%;
          transition-delay: 2000ms; /* $transition-delay-ms */
        }
        
        .device {
          background-color: var(--card-04-bg);
        }
        
        /* .card {
          background-color: var(--card-04-bg-bottom);
        } */
        .bg-card--03 { opacity: 0; }
        .bg-card--04 { opacity: 1; }
      }

      /* Fifth card active */
      body:has(.card:nth-child(4) .submit:checked):has(.card:nth-child(5) .submit:not(:checked)) {
        .status-bar span {
          background-color: var(--card-05-accent);
          width: 100%;
          transition-delay: 2000ms; /* $transition-delay-ms */
        }
        
        .device {
          background-color: var(--card-05-bg);
        }
        
        /* .card {
          background-color: var(--card-05-bg-bottom);
        } */
        .bg-card--04 { opacity: 0; }
        .bg-card--05 { opacity: 1; }
      }

      /* Finished */
      body:has(.card:nth-child(5) .submit:checked) {
        .status { /* Hide status bar */
          opacity: 0 !important; /* Ensure it hides */
          transition: opacity 0.3s 2000ms; /* $transition-delay-ms */
        }
        
        .summary-panel {
          opacity: 1;
        }
        .device { /* Revert device background */
           background-image:  linear-gradient(to bottom, var(--default-bg), var(--default-bg-bottom));
           background-color: transparent; /* remove specific card bg */
           transition-delay: 2000ms; /* $transition-delay-ms */
        }
        .bg-card--05 { opacity: 0; } /* Hide last card background */
      }


      /* Animations */

      @keyframes bouncey01 {
        0% {
          transform: translateX(0) translateY(0) scale(1);
        }
        100% {
          transform: translateX(-30%) translateY(-30%) scale(1.5);
        }
      }

      @keyframes bouncey02 {
        0% {
          transform: translateX(0) translateY(0) scale(1);
        }
        100% {
          transform: translateX(30%) translateY(20%) scale(0.8);
        }
      }

      @keyframes animateOutIntro {
        0% {
          opacity: 1;
          transform: translateZ(0);
        }
        100% {
          opacity: 0;
          transform: translateZ(100px);
          pointer-events: none; /* Ensure it's not interactive after animation */
        }
      }

      @keyframes animateInCards {
        0% {
          opacity: 0;
          transform: translateZ(-40px);
        }
        100% {
          opacity: 1;
          transform: translateZ(0);
        }
      }

      @keyframes animateOut {
      0% {
          opacity: 1;
          transform: translateZ(0) rotateX(0deg);
        }
        100% {
          opacity: 0;
          transform: translateZ(60px) rotateX(15deg); /* Example: slight rotation */
          pointer-events: none;
        }
      }

      @keyframes animateInFirst {
        0% {
          transform: translateZ(-60px) rotateX(0deg);
        }
        100% {
          transform: translateZ(0) rotateX(0deg);
        }
      }

      @keyframes animateInSecond {
        0% {
          transform: translateZ(-120px) rotateX(0deg);
        }
        100% {
          transform: translateZ(-60px) rotateX(0deg);
        }
      }

      @keyframes animateInThird {
        0% {
          transform: translateZ(-180px) rotateX(0deg);
        }
        100% {
          transform: translateZ(-120px) rotateX(0deg);
        }
      }

      @keyframes animateInFirstInner {
        0% {
          opacity: 0.4; /* $opacity-first-stacked */
        }
        100% {
          opacity: 1;
        }
      }

      @keyframes animateInSecondInner {
        0% {
          opacity: 0.2; /* $opacity-second-stacked */
        }
        100% {
          opacity: 0.4; /* $opacity-first-stacked */
        }
      }

      @keyframes animateInThirdInner {
        0% {
          opacity: 0; /* $opacity-third-stacked */
        }
        100% {
          opacity: 0.2; /* $opacity-second-stacked */
        }
      }

      /* Debug (or display) counters */
      .even-counter { /* Not used in HTML */
        &::before {
          content: "Points  " counter(points) "";
        }
      }

      .answered { /* Not used in HTML */
        &::before {
          content: "Answered " counter(answered) "";
        }
      }

      .points-show {
        &::before {
          content: "" counter(points-show) "";
        }
      }

      .points-inline {
        &::before {
          content: "" counter(points-show) "";
        }
      }
    </style>
</head>
<body>
  <div class="device">
    <div class="status">
      <div class="status-bar">
        <span />
      </div>
    </div>
    
    <!--  Card gradient backgrounds  -->
    <div class="bg-card bg-card--01"></div>
    <div class="bg-card bg-card--02"></div>
    <div class="bg-card bg-card--03"></div>
    <div class="bg-card bg-card--04"></div>
    <div class="bg-card bg-card--05"></div>
    
    <!-- Background decorations  -->
    <div class="bg-wrapper">
      <div class="bg bg--alt-01"></div>
      <div class="bg bg--alt-02"></div>
      <div class="bg bg--alt-03"></div>
    </div>
    
    <!-- Intro  -->
    <div class="intro">
      <div class="intro-panel">
        <div class="intro-panel-images">
          <div></div>
          <div></div>
          <div></div>
          <div></div>
        </div>
        <div class="intro-panel-text">
          <h2>Ready to play?</h2>
          <p>Answer five questions to test your 
            knowledge on a range of topics.</p>
          <input type="checkbox" id="introDoneCheckbox" class="intro-done"/>
          <!-- Label removed as checkbox is styled as a button -->
        </div>
      </div>
    </div>
    
  
    
    <!--  Cards -->
    <div class="cards">
      <div class="card">
        <div class="card-inner">
          <div class="card-image">
            <img src="https://assets.codepen.io/215059/card-history.jpg" alt="A historical scene depicted for a quiz question"/>
          </div>
          <div class="card-details">
            <div class="card-question-number">1</div>
            <h3>Who was a US president in 1881?</h3>
            <div class="options">
              <label>
                <input type="radio" name="question-01" class="option answer"/> James A. Garfield
              </label>
              <label>
                <input type="radio" name="question-01" class="option"/> Grover Cleveland
              </label>
              <label>
                <input type="radio" name="question-01" class="option"/> Benjamin Harrison
              </label>
            </div>
            <br/>
            <input type="checkbox" class="submit"/>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-inner">
          <div class="card-image">
            <img src="https://assets.codepen.io/215059/card-culture.jpg" alt="An artistic image representing culture for a quiz question"/>
          </div>
          <div class="card-details">
            <div class="card-question-number">2</div>
            <h3>When did The Weeknd release Blinding Lights?</h3>
            <div class="options">
              <label>
                <input type="radio" name="question-02" class="option"/> 2021
              </label>
              <label>
                <input type="radio" name="question-02" class="option answer"/> 2020
              </label>
              <label>
                <input type="radio" name="question-02" class="option"/> 2019
              </label>
            </div>
            <br/>
            <input type="checkbox" class="submit"/>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-inner">
          <div class="card-image">
            <img src="https://assets.codepen.io/215059/card-geography.jpg" alt="A geographical landscape for a quiz question"/>
          </div>
          <div class="card-details">
            <div class="card-question-number">3</div>
            <h3>What's the name given to the northern lights?</h3>
            <div class="options">
              <label>
                <input type="radio" name="question-03" class="option answer"/> Aurora Borealis
              </label>
              <label>
                <input type="radio" name="question-03" class="option"/> Aurora Australis
              </label>
              <label>
                <input type="radio" name="question-03" class="option"/> Septent Luminaria
              </label>
            </div>
            <br/>
            <input type="checkbox" class="submit"/>
          </div>
        </div>
      </div>
      
      <div class="card">
        <div class="card-inner">
          <div class="card-image">
            <img src="https://assets.codepen.io/215059/card-science.jpg" alt="A science-themed image for a quiz question"/>
          </div>
          <div class="card-details">
            <div class="card-question-number">4</div>
            <h3>What did Marie Curie discover in 1898?</h3>
            <div class="options">
              <label>
                <input type="radio" name="question-04" class="option answer"/> Radium
              </label>
              <label>
                <input type="radio" name="question-04" class="option"/> Polonium
              </label>
              <label>
                <input type="radio" name="question-04" class="option"/> Actinium
              </label>
            </div>
            <br/>
            <input type="checkbox" class="submit"/>
          </div>
        </div>
      </div>
      
      <div class="card">
        <div class="card-inner">
          <div class="card-image">
            <img src="https://assets.codepen.io/215059/card-sport.jpg" alt="A sports-related image for a quiz question"/>
          </div>
          <div class="card-details">
            <div class="card-question-number">5</div>
            <h3>Who won the 1960 Olympics marathon barefoot?</h3>
            <div class="options">
              <label>
                <input type="radio" name="question-05" class="option answer"/> Abebe Bikila
              </label>
              <label>
                <input type="radio" name="question-05" class="option"/> Rhadi Ben Abdesselam
              </label>
              <label>
                <input type="radio" name="question-05" class="option"/>  Bruce Tulloh
              </label>
            </div>
            <br/>
            <input type="checkbox" class="submit"/>
          </div>
        </div>
      </div>
      
      <!-- Summary -->
      <div class="summary">
        <div class="summary-panel">
          <div class="points-show"></div> <!-- Moved outside h2 for better layout control -->
          <h2>Congrats 🥳</h2>
          <p>You finished Pure CSS Quiz with a score of <span class="points-inline"></span> / 5</p>
        </div>
      </div>
    </div>
  </div>
</body>
</html>