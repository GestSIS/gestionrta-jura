import { reactive } from 'vue'

const state = reactive({
  visible: false,
  component: null,
  callback: null,
  size: 0,
  data: null,
})

export default function useModal() {
  const show = (payload) => {
    if (typeof payload === 'string') {
      state.callback = () => Promise.resolve(true);
      state.size = 0;
      state.data = {};
      state.component = payload;
    } else {
      state.callback = payload.callback || (() => Promise.resolve(true));
      state.size = payload?.size ?? 0;
      state.data = payload?.data ?? {};
      state.component = payload.component;
    }
    state.visible = true;
  }
  const close = async (res) => {
    console.log("Called", res)
    await state.callback(res ?? false);
    state.visible = false;
  }
  const resize = (payload) => {
    state.size = payload;
  }
  const confirm = (title, question) => {
    return new Promise((resolve, reject) => {
      show({
        component: 'ModalConfirmation',
        data: {
          title: title,
          question: question,
        },
        callback: (confirmed) => {
          if (confirmed) {
            resolve()
          } else {
            reject();
          }
        },
      });
    })
  }

  return {
    show,
    close,
    confirm,
    resize,
    callback: state.callback,
    state
  }
}
